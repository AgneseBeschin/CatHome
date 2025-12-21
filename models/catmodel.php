<?php
require_once __DIR__ . '/../core/Database.php';

class CatModel {
    private $db;

    public function __construct() {
        // Ottiene l'istanza singleton del database 
        $this->db = Database::getInstance()->getConnection();
    }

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

        foreach ($filters as $key => $value) { //gestione dinamica dei filtri
        if ($key === 'eta') {
            if ($value === 'cucciolo') {
                $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) < 365";
            } elseif ($value === 'adulto') {
                $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) BETWEEN 365 AND 2555";
            } elseif ($value === 'senior') {
                $query .= " AND DATEDIFF(CURRENT_DATE, g.data_nascita) > 2555";
            }
        } else {
            // filtri diretti: razza, sesso, pelo, taglia
            $query .= " AND g.$key = ?";
            $params[] = $value;
            $types .= "s";
        }
    }

        $query .= " GROUP BY g.id ORDER BY g.data_creazione DESC";

        $stmt = $this->db->prepare($query);
        
        // se ci sono parametri (razza, sesso,... ) dobbiamo legarli alla query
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

            if (empty($row['foto_path'])) {
                $row['foto_path'] = 'img/gatti/default.jpg';
                $row['alt_text'] = 'Foto non disponibile per ' . $row['nome'];
            }

            $row['sesso_label'] = ($row['sesso'] === 'M') ? 'Maschio' : 'Femmina';

            $cats[] = $row;
        }

        $stmt->close();
        return $cats;
    }

    private function calculateAge(string $birthDate): string {
        try {
            $dob = new DateTime($birthDate);
            $now = new DateTime();
            $diff = $now->diff($dob);

            if ($diff->y > 0) {
                return $diff->y . ($diff->y == 1 ? " anno" : " anni");
            } elseif ($diff->m > 0) {
                return $diff->m . ($diff->m == 1 ? " mese" : " mesi");
            }
        } catch (Exception $e) {
            return "Età sconosciuta";
        }
    }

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
            return "adulto"; // default in caso di errore
        }
    }

    public function getCatById(int $id): ?array {
        $query = "
            SELECT g.*, f.path AS foto_path, f.alt_text 
            FROM annuncio_gatto g
            LEFT JOIN foto f ON g.id = f.id_annuncio
            WHERE g.id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $cat = $result->fetch_assoc();

        if ($cat) {
            $cat['eta_formattata'] = $this->calculateAge($cat['data_nascita']);
            if (empty($cat['foto_path'])) {
                $cat['foto_path'] = 'img/gatti/default.jpg';
            }
        }

        $stmt->close();
        return $cat;
    }
}
?>