<?php

namespace App\Repository;

use App\Core\Database;
use App\DTO\AdoptionRequestSummary;
use App\Entity\AdoptionRequest;
use App\Entity\CatListing;
use App\Entity\User;
use App\Enum\AdoptionStatus;
use App\Presenter\CatListingPresenter;

class AdoptionRequestRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return AdoptionRequestSummary[] */
    public function getAllRequests(): array
    {
        return $this->findSummaries();
    }

    /**
     * Le richieste di un solo utente: `id_utente` è nel WHERE, non nella query string,
     * così la lista del profilo non può mostrare i dati di qualcun altro.
     *
     * @return AdoptionRequestSummary[]
     */
    public function findByUser(int $userId): array
    {
        return $this->findSummaries($userId);
    }

    /** @return AdoptionRequestSummary[] */
    private function findSummaries(?int $userId = null): array
    {
        $query = "
            SELECT
                r.id              AS r_id,
                r.id_utente,
                r.id_annuncio,
                r.id_admin_gestore,
                r.disabilita_patologie,
                r.allergia,
                r.desiderio,
                r.animali_passati,
                r.veterinario,
                r.messaggio,
                r.status          AS r_status,
                r.data_creazione  AS r_data_creazione,
                r.data_modifica   AS r_data_modifica,

                u.id              AS u_id,
                u.username        AS u_username,
                u.nome            AS u_nome,
                u.cognome         AS u_cognome,
                u.email           AS u_email,
                u.password        AS u_password,
                u.ruolo           AS u_ruolo,

                g.id              AS g_id,
                g.nome            AS g_nome,
                g.razza           AS g_razza,
                g.sesso           AS g_sesso,
                g.data_nascita    AS g_data_nascita,
                g.manto           AS g_manto,
                g.pelo            AS g_pelo,
                g.occhi           AS g_occhi,
                g.taglia          AS g_taglia,
                g.descrizione     AS g_descrizione,
                g.status          AS g_status,
                g.sterilizzazione AS g_sterilizzazione,
                g.microchip       AS g_microchip,
                g.vaccino         AS g_vaccino,
                g.id_utente_inseritore AS g_id_utente_inseritore,
                g.data_creazione  AS g_data_creazione,
                g.data_modifica   AS g_data_modifica

            FROM richiesta_adozione r
            JOIN utente u ON r.id_utente = u.id
            JOIN annuncio_gatto g ON r.id_annuncio = g.id
        " . ($userId !== null ? "WHERE r.id_utente = ?" : "") . "
            ORDER BY r.data_creazione DESC
        ";

        $stmt = $this->db->prepare($query);
        if ($userId !== null) {
            $stmt->bind_param('i', $userId);
        }
        if (!$stmt->execute()) return [];

        $result = $stmt->get_result();
        $summaries = [];

        while ($row = $result->fetch_assoc()) {
            $summaries[] = new AdoptionRequestSummary(
                request: $this->mapRequest($row),
                user:    $this->mapUser($row),
                cat:     $this->mapCat($row),
            );
        }
        $stmt->close();

        return $summaries;
    }

    private function mapRequest(array $row): AdoptionRequest
    {
        $request = new AdoptionRequest();
        $request->setId((int) $row['r_id']);
        $request->setUserId((int) $row['id_utente']);
        $request->setListingId((int) $row['id_annuncio']);
        $request->setAdminManagerId($row['id_admin_gestore'] !== null ? (int) $row['id_admin_gestore'] : null);
        $request->setDisabilitiesPathologies($row['disabilita_patologie']);
        $request->setAllergy($row['allergia'] !== null ? (bool) $row['allergia'] : null);
        $request->setDesire($row['desiderio']);
        $request->setPastPets($row['animali_passati']);
        $request->setVeterinarian($row['veterinario'] !== null ? (bool) $row['veterinario'] : null);
        $request->setMessage($row['messaggio']);
        $request->setStatus(AdoptionStatus::from($row['r_status']));
        $request->setCreatedAt(new \DateTime($row['r_data_creazione']));
        $request->setUpdatedAt(new \DateTime($row['r_data_modifica']));
        return $request;
    }

    private function mapUser(array $row): User
    {
        $user = new User();
        $user->setId((int) $row['u_id'])
             ->setUsername($row['u_username'])
             ->setName($row['u_nome'])
             ->setSurname($row['u_cognome'])
             ->setEmail($row['u_email'])
             ->setPassword($row['u_password'])
             ->setRole($row['u_ruolo']);
        return $user;
    }

    private function mapUserDetailed(array $row): User
    {
        $user = $this->mapUser($row);
        if (!empty($row['u_data_nascita'])) {
            $user->setBirthDate(new \DateTime($row['u_data_nascita']));
        }
        $user->setTelephone($row['u_telefono'] ?? null);
        $user->setTaxCode($row['u_cf'] ?? null);
        $user->setFamilyMembers($row['u_num_famiglia'] !== null ? (int) $row['u_num_famiglia'] : null);
        return $user;
    }

    public function findDetailById(int $id): ?AdoptionRequestSummary
    {
        $query = "
            SELECT
                r.id              AS r_id,
                r.id_utente,
                r.id_annuncio,
                r.id_admin_gestore,
                r.disabilita_patologie,
                r.allergia,
                r.desiderio,
                r.animali_passati,
                r.veterinario,
                r.messaggio,
                r.status          AS r_status,
                r.data_creazione  AS r_data_creazione,
                r.data_modifica   AS r_data_modifica,

                u.id              AS u_id,
                u.username        AS u_username,
                u.nome            AS u_nome,
                u.cognome         AS u_cognome,
                u.email           AS u_email,
                u.password        AS u_password,
                u.ruolo           AS u_ruolo,
                u.data_nascita    AS u_data_nascita,
                u.telefono        AS u_telefono,
                u.cf              AS u_cf,
                u.num_famiglia    AS u_num_famiglia,

                g.id              AS g_id,
                g.nome            AS g_nome,
                g.razza           AS g_razza,
                g.sesso           AS g_sesso,
                g.data_nascita    AS g_data_nascita,
                g.manto           AS g_manto,
                g.pelo            AS g_pelo,
                g.occhi           AS g_occhi,
                g.taglia          AS g_taglia,
                g.descrizione     AS g_descrizione,
                g.status          AS g_status,
                g.sterilizzazione AS g_sterilizzazione,
                g.microchip       AS g_microchip,
                g.vaccino         AS g_vaccino,
                g.id_utente_inseritore AS g_id_utente_inseritore,
                g.data_creazione  AS g_data_creazione,
                g.data_modifica   AS g_data_modifica

            FROM richiesta_adozione r
            JOIN utente u ON r.id_utente = u.id
            JOIN annuncio_gatto g ON r.id_annuncio = g.id
            WHERE r.id = ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) return null;

        return new AdoptionRequestSummary(
            request: $this->mapRequest($row),
            user:    $this->mapUserDetailed($row),
            cat:     $this->mapCat($row),
        );
    }

    public function findByUserAndCat(int $userId, int $listingId): ?AdoptionRequest
    {
        $query = "
            SELECT
                id               AS r_id,
                id_utente,
                id_annuncio,
                id_admin_gestore,
                disabilita_patologie,
                allergia,
                desiderio,
                animali_passati,
                veterinario,
                messaggio,
                status           AS r_status,
                data_creazione   AS r_data_creazione,
                data_modifica    AS r_data_modifica
            FROM richiesta_adozione
            WHERE id_utente = ? AND id_annuncio = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ii', $userId, $listingId);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? $this->mapRequest($row) : null;
    }

    /**
     * Richieste collegate a un annuncio, raggruppate per stato.
     * Serve a dire all'admin che cosa blocca l'eliminazione, prima che la tenti.
     *
     * @return array<string,int> stato => numero di richieste (solo gli stati presenti)
     */
    public function countByCat(int $catId): array
    {
        $stmt = $this->db->prepare(
            "SELECT status, COUNT(*) AS n FROM richiesta_adozione WHERE id_annuncio = ? GROUP BY status"
        );
        $stmt->bind_param('i', $catId);
        if (!$stmt->execute()) return [];

        $result = $stmt->get_result();
        $counts = [];
        while ($row = $result->fetch_assoc()) {
            $counts[(string) $row['status']] = (int) $row['n'];
        }
        $stmt->close();

        return $counts;
    }

    public function insert(AdoptionRequest $request): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO richiesta_adozione
                (id_utente, id_annuncio, disabilita_patologie, allergia, desiderio, animali_passati, veterinario, messaggio, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $userId = $request->getUserId();
        $listingId = $request->getListingId();
        $disabilities = $request->getDisabilitiesPathologies();
        $allergy = $request->hasAllergy() === null ? null : (int) $request->hasAllergy();
        $desire = $request->getDesire();
        $pastPets = $request->getPastPets();
        $vet = $request->getVeterinarian() === null ? null : (int) $request->getVeterinarian();
        $message = $request->getMessage();
        $status = $request->getStatus()->value;

        $stmt->bind_param(
            'iisississ',
            $userId,
            $listingId,
            $disabilities,
            $allergy,
            $desire,
            $pastPets,
            $vet,
            $message,
            $status
        );
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;
    }

    public function update(AdoptionRequest $request): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE richiesta_adozione
             SET disabilita_patologie = ?, allergia = ?, desiderio = ?, animali_passati = ?, veterinario = ?, messaggio = ?
             WHERE id = ? AND id_utente = ?"
        );

        $disabilities = $request->getDisabilitiesPathologies();
        $allergy = $request->hasAllergy() === null ? null : (int) $request->hasAllergy();
        $desire = $request->getDesire();
        $pastPets = $request->getPastPets();
        $vet = $request->getVeterinarian() === null ? null : (int) $request->getVeterinarian();
        $message = $request->getMessage();
        $id = $request->getId();
        $userId = $request->getUserId();

        $stmt->bind_param(
            'sissisii',
            $disabilities,
            $allergy,
            $desire,
            $pastPets,
            $vet,
            $message,
            $id,
            $userId
        );
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM richiesta_adozione WHERE id = ? AND id_utente = ?");
        $stmt->bind_param('ii', $id, $userId);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function approve(int $requestId, int $adminId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE richiesta_adozione SET status='accettata', id_admin_gestore=? WHERE id=? AND status='pendente'"
        );
        $stmt->bind_param('ii', $adminId, $requestId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function reject(int $requestId, int $adminId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE richiesta_adozione SET status='rifiutata', id_admin_gestore=? WHERE id=? AND status='pendente'"
        );
        $stmt->bind_param('ii', $adminId, $requestId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function rejectOtherPending(int $catId, int $approvedRequestId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE richiesta_adozione SET status='rifiutata' WHERE id_annuncio=? AND id != ? AND status='pendente'"
        );
        $stmt->bind_param('ii', $catId, $approvedRequestId);
        $stmt->execute();
        $stmt->close();
    }

    private function mapCat(array $row): CatListing
    {
        return CatListingPresenter::getCatFromRow([
            'id'                   => $row['g_id'],
            'nome'                 => $row['g_nome'],
            'razza'                => $row['g_razza'],
            'sesso'                => $row['g_sesso'],
            'data_nascita'         => $row['g_data_nascita'],
            'manto'                => $row['g_manto'],
            'pelo'                 => $row['g_pelo'],
            'occhi'                => $row['g_occhi'],
            'taglia'               => $row['g_taglia'],
            'descrizione'          => $row['g_descrizione'],
            'status'               => $row['g_status'],
            'sterilizzazione'      => $row['g_sterilizzazione'],
            'microchip'            => $row['g_microchip'],
            'vaccino'              => $row['g_vaccino'],
            'id_utente_inseritore' => $row['g_id_utente_inseritore'],
            'data_creazione'       => $row['g_data_creazione'],
            'data_modifica'        => $row['g_data_modifica'],
        ]);
    }
}
