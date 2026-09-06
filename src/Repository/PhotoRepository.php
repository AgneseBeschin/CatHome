<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Photo;
use DateTime;
use Exception;

class PhotoRepository {
    // I path in tabella sono radicati in public/ (es. /media/uploads/x.png)
    private const PUBLIC_DIR = __DIR__ . '/../../public';
    private const UPLOAD_DIR = self::PUBLIC_DIR . '/media/uploads';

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

    public function create(Photo $photo): int {
        $stmt = $this->db->prepare("INSERT INTO foto (id_annuncio, path, alt_text) VALUES (?, ?, ?)");

        $catId   = $photo->getIdListing();
        $path    = $photo->getPath();
        $altText = $photo->getAltText();

        $stmt->bind_param('iss', $catId, $path, $altText);
        if (!$stmt->execute()) return 0;
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    // id_annuncio nella WHERE: gli id arrivano da un form, impedisce di toccare le foto di un altro annuncio
    public function updateAltText(int $id, int $catId, string $altText): bool {
        $stmt = $this->db->prepare("UPDATE foto SET alt_text = ? WHERE id = ? AND id_annuncio = ?");
        $stmt->bind_param('sii', $altText, $id, $catId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id, int $catId): bool {
        // Il path va letto prima della DELETE: dopo, l'informazione è persa e il file resta orfano
        $stmt = $this->db->prepare("SELECT path FROM foto WHERE id = ? AND id_annuncio = ?");
        $stmt->bind_param('ii', $id, $catId);
        $stmt->execute();
        $path = $stmt->get_result()->fetch_assoc()['path'] ?? null;
        $stmt->close();

        $stmt = $this->db->prepare("DELETE FROM foto WHERE id = ? AND id_annuncio = ?");
        $stmt->bind_param('ii', $id, $catId);
        $ok = $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();

        // il file si tocca solo se la riga è sparita davvero
        if ($ok && $deleted > 0) self::deleteFile($path);

        return $ok;
    }

    /**
     * Cancella dal disco il file di una foto già rimossa dal DB.
     *
     * Il path arriva sempre da una colonna `foto.path`, mai da input utente, ma viene comunque
     * normalizzato e confinato dentro public/media/uploads/: un path traversal qui cancellerebbe
     * file arbitrari del filesystem. File già assente → realpath() è false e non si fa nulla,
     * senza warning.
     *
     * Va chiamata solo a transazione conclusa: un rollback non ripristina un file cancellato.
     */
    public static function deleteFile(?string $path): void {
        if ($path === null || $path === '') return;

        $uploadDir = realpath(self::UPLOAD_DIR);
        $file      = realpath(self::PUBLIC_DIR . '/' . ltrim($path, '/'));

        if ($uploadDir === false || $file === false) return;
        if (!str_starts_with($file, $uploadDir . DIRECTORY_SEPARATOR)) return;

        if (is_file($file)) unlink($file);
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