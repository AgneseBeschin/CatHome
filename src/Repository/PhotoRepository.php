<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Photo;
use DateTime;
use Exception;

class PhotoRepository {
    private $db;

    public function __construct() {
        // Ottiene l'istanza singleton del database
        $this->db = Database::getInstance()->getConnection();
    }

    public function getPhotosByCat(int $catId): array {
        $query = "
            SELECT *
            FROM foto
            WHERE id_annuncio = ?
            ORDER BY id DESC -- Mostriamo i più recenti
        ";
        $preparedQuery = $this->db->prepare($query);
        $preparedQuery->bind_param("i", $catId);
        if (!$preparedQuery->execute()) return [];
        $result = $preparedQuery->get_result();
        $photos = [];

        while ($row = $result->fetch_assoc()) {
            $photos[] = $this->getPhotoFromRow($row);
        }

        $preparedQuery->close();
        return $photos;
    }

    private function getPhotoFromRow($row): Photo {
        $photo = new Photo();
        $photo->setId($row['id']);
        $photo->setIdListing($row['id_annuncio']);
        $photo->setAltText($row['alt_text']);
        $photo->setPath($row['path']);

        return $photo;
    }
}