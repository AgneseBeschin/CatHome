<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\CatListing;
use App\Presenter\CatListingPresenter;
use DateTime;
use Exception;

class CatListingRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllCats(): array
    {
        $query = "SELECT * FROM annuncio_gatto ORDER BY data_creazione DESC";
        $result = $this->db->query($query);

        $cats = [];
        while ($row = $result->fetch_assoc()) {
            $cats[] = CatListingPresenter::getCatFromRow($row);
        }
        return $cats;
    }

    public function countAvailable(): int
    {
        $result = $this->db->query("SELECT COUNT(*) FROM annuncio_gatto WHERE status = 'disponibile'");
        return (int) $result->fetch_row()[0];
    }

    public function getAdoptedCats(?int $limit = null): array
    {
        $query = "SELECT * FROM annuncio_gatto WHERE status = 'adottato' ORDER BY data_modifica DESC";

        if ($limit !== null) {
            $query .= " LIMIT ?";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("i", $limit);
        } else {
            $stmt = $this->db->prepare($query);
        }

        if (!$stmt->execute()) return [];

        $result = $stmt->get_result();
        $cats = [];
        while ($row = $result->fetch_assoc()) {
            $cats[] = CatListingPresenter::getCatFromRow($row);
        }
        $stmt->close();
        return $cats;
    }

    public function getAvailableCats(array $filters = []): array
    {
        $query = "SELECT * FROM annuncio_gatto WHERE status = 'disponibile'";
        $params = [];
        $types = "";

        $columnMap = [
            'breed'  => 'razza',
            'gender' => 'sesso',
            'fur'    => 'pelo',
            'size'   => 'taglia',
        ];

        foreach ($filters as $key => $value) {
            if ($key === 'age') {
                if ($value === 'cucciolo') {
                    $query .= " AND DATEDIFF(CURRENT_DATE, data_nascita) < 365";
                } elseif ($value === 'adulto') {
                    $query .= " AND DATEDIFF(CURRENT_DATE, data_nascita) BETWEEN 365 AND 2555";
                } elseif ($value === 'senior') {
                    $query .= " AND DATEDIFF(CURRENT_DATE, data_nascita) > 2555";
                }
            } elseif (isset($columnMap[$key])) {
                $column = $columnMap[$key];
                $query .= " AND $column = ?";
                $params[] = $value;
                $types .= "s";
            }
        }

        $query .= " ORDER BY data_creazione DESC";

        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) return [];

        $result = $stmt->get_result();
        $cats = [];
        while ($row = $result->fetch_assoc()) {
            $cats[] = CatListingPresenter::getCatFromRow($row);
        }
        $stmt->close();
        return $cats;
    }

    public function markAsAdopted(int $catId): bool
    {
        $stmt = $this->db->prepare("UPDATE annuncio_gatto SET status='adottato' WHERE id=?");
        $stmt->bind_param('i', $catId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getCatById(int $id): ?CatListing
    {
        $query = "SELECT * FROM annuncio_gatto WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? CatListingPresenter::getCatFromRow($row) : null;
    }

    public function getCatByName(string $name): ?CatListing
    {
        $query = "SELECT * FROM annuncio_gatto WHERE nome = ? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $name);

        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? CatListingPresenter::getCatFromRow($row) : null;
    }
}
