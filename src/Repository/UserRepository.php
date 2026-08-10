<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\User;

class UserRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM utente WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM utente WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function findByEmailOrUsername(string $identifier): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM utente WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $identifier, $identifier);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function findRoleById(int $id): ?string
    {
        $stmt = $this->db->prepare("SELECT ruolo FROM utente WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) return null;

        $row = $stmt->get_result()->fetch_row();
        $stmt->close();
        return $row ? $row[0] : null;
    }

    public function existsByUsername(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM utente WHERE username = ?");
        $stmt->bind_param("s", $username);
        if (!$stmt->execute()) return false;
        $count = (int) $stmt->get_result()->fetch_row()[0];
        $stmt->close();
        return $count > 0;
    }

    public function count(): int
    {
        $result = $this->db->query("SELECT COUNT(*) FROM utente");
        return (int) $result->fetch_row()[0];
    }

    public function create(User $user): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO utente (username, nome, cognome, email, password, ruolo) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $username = $user->getUsername();
        $nome     = $user->getName();
        $cognome  = $user->getSurname();
        $email    = $user->getEmail();
        $password = $user->getPassword();
        $ruolo    = $user->getRole();
        $stmt->bind_param("ssssss", $username, $nome, $cognome, $email, $password, $ruolo);
        if (!$stmt->execute()) return 0;
        $id = (int) $this->db->insert_id;
        $stmt->close();
        return $id;
    }

    private function mapRowToUser(array $row): User
    {
        $user = new User();
        $user->setId((int) $row['id'])
             ->setUsername($row['username'])
             ->setName($row['nome'])
             ->setSurname($row['cognome'])
             ->setEmail($row['email'])
             ->setPassword($row['password'])
             ->setRole($row['ruolo']);

        if (!empty($row['data_nascita'])) {
            $user->setBirthDate(new \DateTime($row['data_nascita']));
        }
        if (!empty($row['telefono'])) {
            $user->setTelephone($row['telefono']);
        }
        if (!empty($row['cf'])) {
            $user->setTaxCode($row['cf']);
        }
        if (isset($row['num_famiglia'])) {
            $user->setFamilyMembers((int) $row['num_famiglia']);
        }

        return $user;
    }
}
