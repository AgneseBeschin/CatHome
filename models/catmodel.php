<?php
require_once __DIR__ . '/../core/database.php';

class CatModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Recupera tutti i gatti disponibili con una loro foto (se presente)
    public function getGattiDisponibili() {
        $cats = [];
        
        // Subquery per prendere UNA sola foto per gatto (la prima inserita o con id più basso)
        $sql = "SELECT 
                    a.id, 
                    a.nome, 
                    a.sesso, 
                    a.razza, 
                    a.descrizione,
                    (SELECT f.path FROM foto f WHERE f.id_annuncio = a.id LIMIT 1) as foto_path,
                    (SELECT f.alt_text FROM foto f WHERE f.id_annuncio = a.id LIMIT 1) as foto_alt
                FROM annuncio_gatto a 
                WHERE a.status = 'disponibile' 
                ORDER BY a.data_creazione DESC";
        
        $result = $this->db->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $cats[] = $row;
            }
        }
        return $cats;
    }
}
?>