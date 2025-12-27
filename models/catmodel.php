<?php
require_once __DIR__ . '/../core/Database.php';

class CatModel {
    private $db;

    public function __construct() {
        // Ottiene l'istanza singleton del database 
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Recupera i gatti che sono stati adottati (status = 'adottato')
     * @param int $limit Numero massimo di gatti da restituire
     */
    public function getAdoptedCats(int $limit = 4): array {
        $query = "
            SELECT 
                g.id, g.nome, g.razza, g.sesso, g.data_nascita, 
                f.path AS foto_path, f.alt_text
            FROM annuncio_gatto g
            LEFT JOIN foto f ON g.id = f.id_annuncio
            WHERE g.status = 'adottato'
            GROUP BY g.id 
            ORDER BY g.data_modifica DESC -- Mostriamo i più recenti
            LIMIT ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $limit);
        
        if (!$stmt->execute()) return [];

        $result = $stmt->get_result();
        $cats = [];

        while ($row = $result->fetch_assoc()) {
            $row['eta_formattata'] = $this->calculateAge($row['data_nascita']);
            if (empty($row['foto_path'])) {
                $row['foto_path'] = 'img/gatti/default.jpg';
                $row['alt_text'] = 'Foto non disponibile';
            }
            $row['sesso_label'] = ($row['sesso'] === 'M') ? 'Maschio' : 'Femmina';
            $cats[] = $row;
        }
        $stmt->close();
        return $cats;
    }

    /**
     * Recupera i gatti disponibili per la lista (pagina "I nostri gatti").
     * Supporta i filtri dinamici (razza, età, sesso, etc).
     */
    public function getAvailableCats(array $filters = []): array {
        $query = "
            SELECT 
                g.id, 
                g.nome, 
                g.razza, 
                g.sesso, 
                g.data_nascita, 
                g.pelo,
                g.taglia,
                f.path AS foto_path, 
                f.alt_text
            FROM annuncio_gatto g
            LEFT JOIN foto f ON g.id = f.id_annuncio
            WHERE g.status = 'disponibile'
        ";
        
        $params = [];
        $types = "";

        // Gestione dinamica dei filtri
        foreach ($filters as $key => $value) {
            if ($key === 'eta') {
                if ($value === 'cucciolo') {
                    // Meno di 1 anno (365 giorni)
                    $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) < 365";
                } elseif ($value === 'adulto') {
                    // Tra 1 e 7 anni (365 - 2555 giorni)
                    $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) BETWEEN 365 AND 2555";
                } elseif ($value === 'senior') {
                    // Più di 7 anni
                    $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) > 2555";
                }
            } else {
                // Filtri diretti: razza, sesso, pelo, taglia
                // Controllo base per evitare SQL injection sui nomi colonna (whitelist implicita)
                $allowedColumns = ['razza', 'sesso', 'pelo', 'taglia', 'manto'];
                if (in_array($key, $allowedColumns)) {
                    $query .= " AND g.$key = ?";
                    $params[] = $value;
                    $types .= "s";
                }
            }
        }

        // Raggruppa per ID per evitare duplicati
        $query .= " GROUP BY g.id ORDER BY g.data_creazione DESC";

        $stmt = $this->db->prepare($query);
        
        // Se ci sono parametri, li leghiamo alla query
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            if (defined('Config::DEBUG_MODE') && Config::DEBUG_MODE) {
                die("Errore query: " . $stmt->error);
            }
            return [];
        }

        $result = $stmt->get_result();
        $cats = [];

        // Elaborazione dati per la View
        while ($row = $result->fetch_assoc()) {
            
            $row['eta_formattata'] = $this->calculateAge($row['data_nascita']);

            // Gestione immagine di default
            if (empty($row['foto_path'])) {
                $row['foto_path'] = 'img/gatti/default.jpg';
                $row['alt_text'] = 'Foto non disponibile per ' . $row['nome'];
            }

            // Label sesso estesa
            $row['sesso_label'] = ($row['sesso'] === 'M') ? 'Maschio' : 'Femmina';

            $cats[] = $row;
        }

        $stmt->close();
        return $cats;
    }

    /**
     * Recupera TUTTI i dati di un gatto specifico per la pagina di dettaglio.
     * Include l'array completo delle immagini per il carosello.
     */
    public function getCatById(int $id): ?array {
        // Recuperiamo i dati testuali del gatto
        $query = "SELECT * FROM annuncio_gatto WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            return null;
        }

        $result = $stmt->get_result();
        $cat = $result->fetch_assoc();
        $stmt->close();

        if ($cat) {
            $cat['eta_formattata'] = $this->calculateAge($cat['data_nascita']);
            
            // 2. Recuperiamo TUTTE le immagini associate 
            $cat['images'] = $this->getCatImages($id);
            
            // Impostiamo la prima immagine come principale 
            if (!empty($cat['images'])) {
                $cat['main_photo'] = $cat['images'][0]['path'];
                $cat['main_alt'] = $cat['images'][0]['alt_text'];
                $cat['foto_path'] = $cat['images'][0]['path'];
            } else {
                $defaultImg = 'img/gatti/default.jpg';
                $defaultAlt = 'Foto non disponibile';
                
                $cat['main_photo'] = $defaultImg;
                $cat['foto_path'] = $defaultImg;
                $cat['main_alt'] = $defaultAlt;
                $cat['images'] = []; 
            }
        }

        return $cat;
    }

    // Recupera tutte le immagini associate a un gatto
    private function getCatImages(int $catId): array {
        $query = "SELECT path, alt_text FROM foto WHERE id_annuncio = ? ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $catId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $images = [];
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }
        $stmt->close();
        return $images;
    }

    // Calcola l'età formattata in anni o mesi
    private function calculateAge(string $birthDate): string {
        try {
            $dob = new DateTime($birthDate);
            $now = new DateTime();
            $diff = $now->diff($dob);

            if ($diff->y > 0) {
                return $diff->y . ($diff->y == 1 ? " anno" : " anni");
            } elseif ($diff->m > 0) {
                return $diff->m . ($diff->m == 1 ? " mese" : " mesi");
            } else {
                return "Appena nato";
            }
        } catch (Exception $e) {
            return "Età sconosciuta";
        }
    }

    // Determina la categoria di età basata sulla data di nascita
    public function getAgeCategory(string $birthDate): string {
        try {
            $dob = new DateTime($birthDate);
            $now = new DateTime();
            $diff = $now->diff($dob);
            $years = $diff->y;

            if ($years < 1) {
                return "cucciolo"; // meno di 1 anno
            } elseif ($years >= 1 && $years < 8) {
                return "adulto";   // da 1 a 7 anni
            } else {
                return "senior";  // da 8 anni in su
            }
        } catch (Exception $e) {
            return "adulto"; 
        }
    }
}

?>