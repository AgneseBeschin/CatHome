<?php

namespace App\Entity;

class User
{
    private ?int $id = null;
    private string $username;
    private string $name;
    private string $surname;
    private string $email;
    private string $password;
    private string $role;
    private ?\DateTime $birthDate = null;
    private ?string $telephone = null;
    private ?string $taxCode = null;
    private ?int $familyMembers = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): User
    {
        $this->id = $id;
        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): User
    {
        $this->username = $username;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): User
    {
        $this->name = $name;
        return $this;
    }

    public function getSurname(): string
    {
        return $this->surname;
    }

    public function setSurname(string $surname): User
    {
        $this->surname = $surname;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): User
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): User
    {
        $this->password = $password;
        return $this;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): User
    {
        $this->role = $role;
        return $this;
    }

    public function getBirthDate(): ?\DateTime
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTime $birthDate): User
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): User
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getTaxCode(): ?string
    {
        return $this->taxCode;
    }

    public function setTaxCode(?string $taxCode): User
    {
        $this->taxCode = $taxCode;
        return $this;
    }

    public function getFamilyMembers(): ?int
    {
        return $this->familyMembers;
    }

    public function setFamilyMembers(?int $familyMembers): User
    {
        $this->familyMembers = $familyMembers;
        return $this;
    }
}