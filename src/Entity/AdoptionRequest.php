<?php

namespace App\Entity;

use App\Enum\AdoptionStatus;

class AdoptionRequest
{
    private ?int $id = null;

    private int $userId;
    private int $listingId;

    private ?int $adminManagerId = null;

    private ?string $disabilitiesPathologies = null;
    private ?bool $allergy = false;
    private ?string $desire = null;
    private ?string $pastPets = null;
    private ?bool $veterinarian = null;
    private ?string $message = null;

    private AdoptionStatus $status;

    private ?\DateTime $createdAt = null;
    private ?\DateTime $updatedAt = null;

    /**
     * Getters and Setters
     */

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function getListingId(): int
    {
        return $this->listingId;
    }

    public function setListingId(int $listingId): void
    {
        $this->listingId = $listingId;
    }

    public function getAdminManagerId(): ?int
    {
        return $this->adminManagerId;
    }

    public function setAdminManagerId(?int $adminManagerId): void
    {
        $this->adminManagerId = $adminManagerId;
    }

    public function getDisabilitiesPathologies(): ?string
    {
        return $this->disabilitiesPathologies;
    }

    public function setDisabilitiesPathologies(?string $disabilitiesPathologies): void
    {
        $this->disabilitiesPathologies = $disabilitiesPathologies;
    }

    public function hasAllergy(): ?bool
    {
        return $this->allergy;
    }

    public function setAllergy(?bool $allergy): void
    {
        $this->allergy = $allergy;
    }

    public function getDesire(): ?string
    {
        return $this->desire;
    }

    public function setDesire(?string $desire): void
    {
        $this->desire = $desire;
    }

    public function getPastPets(): ?string
    {
        return $this->pastPets;
    }

    public function setPastPets(?string $pastPets): void
    {
        $this->pastPets = $pastPets;
    }

    public function getVeterinarian(): ?bool
    {
        return $this->veterinarian;
    }

    public function setVeterinarian(?bool $veterinarian): void
    {
        $this->veterinarian = $veterinarian;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function getStatus(): AdoptionStatus
    {
        return $this->status;
    }

    public function setStatus(AdoptionStatus $status): void
    {
        $this->status = $status;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}