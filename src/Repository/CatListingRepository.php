<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\CatListing;
use App\Enum\CatListing\ListingStatus;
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

    /**
     * Filtri riconosciuti: status, breed, gender, fur, size, age.
     * Chiavi sconosciute vengono ignorate: i valori finiscono sempre in prepared statement.
     */
    public function getAllCats(array $filters = []): array
    {
        $query = "SELECT * FROM annuncio_gatto WHERE 1 = 1";
        $params = [];
        $types = "";

        $columnMap = [
            'status' => 'status',
            'breed'  => 'razza',
            'gender' => 'sesso',
            'fur'    => 'pelo',
            'size'   => 'taglia',
        ];

        // le fasce devono combaciare con CatListingPresenter::getAgeCategory,
        // altrimenti i filtri lato client mostrano opzioni che non danno risultati
        $ageConditions = [
            'cucciolo' => "TIMESTAMPDIFF(YEAR, data_nascita, CURRENT_DATE) < 1",
            'adulto'   => "TIMESTAMPDIFF(YEAR, data_nascita, CURRENT_DATE) BETWEEN 1 AND 7",
            'senior'   => "TIMESTAMPDIFF(YEAR, data_nascita, CURRENT_DATE) >= 8",
        ];

        foreach ($filters as $key => $value) {
            if ($key === 'age') {
                if (isset($ageConditions[$value])) {
                    $query .= " AND " . $ageConditions[$value];
                }
            } elseif (isset($columnMap[$key])) {
                $query .= " AND " . $columnMap[$key] . " = ?";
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
        // lo status non è negoziabile sul sito pubblico: sovrascrive un eventuale filtro in arrivo
        return $this->getAllCats(array_merge($filters, ['status' => ListingStatus::Available->value]));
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

    public function create(CatListing $cat): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO annuncio_gatto
                (nome, razza, sesso, data_nascita, manto, pelo, occhi, taglia, descrizione, status, sterilizzazione, microchip, vaccino, id_utente_inseritore)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        // I null restano null: MySQLi invia un local PHP null come SQL NULL anche legato come 's'
        $nome            = $cat->getName();
        $razza           = $cat->getBreed()->value;
        $sesso           = $cat->getGender()->value;
        $dataNascita     = $cat->getBirthDate()?->format('Y-m-d');
        $manto           = $cat->getCoatColor()?->value;
        $pelo            = $cat->getFurLength()?->value;
        $occhi           = $cat->getEyeColor()?->value;
        $taglia          = $cat->getSize()?->value;
        $descrizione     = $cat->getDescription();
        $status          = $cat->getStatus()->value;
        $sterilizzazione = (int) $cat->isNeutered();
        $microchip       = (int) $cat->isHasMicrochip();
        $vaccino         = (int) $cat->isVaccinated();
        $inseritore      = $cat->getPublisherId();

        $stmt->bind_param(
            'ssssssssssiiii',
            $nome,
            $razza,
            $sesso,
            $dataNascita,
            $manto,
            $pelo,
            $occhi,
            $taglia,
            $descrizione,
            $status,
            $sterilizzazione,
            $microchip,
            $vaccino,
            $inseritore
        );
        if (!$stmt->execute()) return 0;
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    public function update(CatListing $cat): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE annuncio_gatto
             SET nome = ?, razza = ?, sesso = ?, data_nascita = ?, manto = ?, pelo = ?, occhi = ?, taglia = ?,
                 descrizione = ?, status = ?, sterilizzazione = ?, microchip = ?, vaccino = ?
             WHERE id = ?"
        );

        $nome            = $cat->getName();
        $razza           = $cat->getBreed()->value;
        $sesso           = $cat->getGender()->value;
        $dataNascita     = $cat->getBirthDate()?->format('Y-m-d');
        $manto           = $cat->getCoatColor()?->value;
        $pelo            = $cat->getFurLength()?->value;
        $occhi           = $cat->getEyeColor()?->value;
        $taglia          = $cat->getSize()?->value;
        $descrizione     = $cat->getDescription();
        $status          = $cat->getStatus()->value;
        $sterilizzazione = (int) $cat->isNeutered();
        $microchip       = (int) $cat->isHasMicrochip();
        $vaccino         = (int) $cat->isVaccinated();
        $id              = $cat->getId();

        $stmt->bind_param(
            'ssssssssssiiii',
            $nome,
            $razza,
            $sesso,
            $dataNascita,
            $manto,
            $pelo,
            $occhi,
            $taglia,
            $descrizione,
            $status,
            $sterilizzazione,
            $microchip,
            $vaccino,
            $id
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * `foto` ha ON DELETE CASCADE: le righe se ne vanno da sole, i file no.
     * `richiesta_adozione` ha ON DELETE RESTRICT: con richieste collegate il DBMS rifiuta la
     * DELETE e questo metodo torna false (il chiamante avvisa prima — CatFormController).
     */
    public function delete(int $id): bool
    {
        $paths = [];

        // Lettura dei path e DELETE nella stessa transazione: i file cancellati dopo devono
        // essere esattamente quelli delle righe sparite. Dopo la DELETE il CASCADE li ha già
        // rimossi e l'informazione non è più recuperabile.
        $this->db->begin_transaction();

        try {
            $stmt = $this->db->prepare("SELECT path FROM foto WHERE id_annuncio = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $paths[] = $row['path'];
            }
            $stmt->close();

            $stmt = $this->db->prepare("DELETE FROM annuncio_gatto WHERE id = ?");
            $stmt->bind_param('i', $id);
            $ok = $stmt->execute();
            $stmt->close();

            if (!$ok) {
                $this->db->rollback();
                return false;
            }

            $this->db->commit();
        } catch (Exception $e) {
            // fra gli errori possibili c'è la violazione della FK RESTRICT su richiesta_adozione
            $this->db->rollback();
            return false;
        }

        // Solo a commit riuscito: un rollback non ripristina un file cancellato.
        foreach ($paths as $path) {
            PhotoRepository::deleteFile($path);
        }

        return true;
    }

    public function existsByName(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT 1 FROM annuncio_gatto WHERE nome = ? AND id <> ? LIMIT 1");
            $stmt->bind_param('si', $name, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT 1 FROM annuncio_gatto WHERE nome = ? LIMIT 1");
            $stmt->bind_param('s', $name);
        }

        if (!$stmt->execute()) return false;

        $row = $stmt->get_result()->fetch_row();
        $stmt->close();
        return $row !== null;
    }
}
