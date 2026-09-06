<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Lead;

class LeadRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insert(Lead $lead): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO `lead` (nome, cognome, email, telefono, messaggio) VALUES (?, ?, ?, ?, ?)"
        );
        $name = $lead->getName();
        $surname = $lead->getSurname();
        $email = $lead->getEmail();
        $telephone = $lead->getTelephone();
        $message = $lead->getMessage();
        $stmt->bind_param('sssss', $name, $surname, $email, $telephone, $message);
        $stmt->execute();
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) FROM `lead`");
        return (int) $result->fetch_row()[0];
    }

    /** @return Lead[] */
    public function getAll(): array
    {
        $result = $this->db->query("SELECT * FROM `lead` ORDER BY data_creazione DESC");

        $leads = [];
        while ($row = $result->fetch_assoc()) {
            $leads[] = $this->mapRowToLead($row);
        }
        return $leads;
    }

    private function mapRowToLead(array $row): Lead
    {
        $lead = new Lead();
        $lead->setId((int) $row['id'])
             ->setName($row['nome'])
             ->setSurname($row['cognome'])
             ->setEmail($row['email'])
             ->setTelephone($row['telefono'])
             ->setMessage($row['messaggio'])
             ->setCreatedAt(new \DateTimeImmutable($row['data_creazione']));
        return $lead;
    }
}
