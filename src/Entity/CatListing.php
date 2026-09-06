<?php

namespace App\Entity;

use App\Enum\CatListing\Breed;
use App\Enum\CatListing\CoatColor;
use App\Enum\CatListing\EyeColor;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\Size;
use DateTimeImmutable;
use App\Enum\CatListing\ListingStatus;

class CatListing
{
    private ?int $id = null;

    private string $name = '';

    private Breed $breed = Breed::Unknown;

    private Gender $gender;

    private ?DateTimeImmutable $birthDate = null;

    private ?CoatColor $coatColor = null;

    private ?FurLength $furLength = null;

    private ?EyeColor $eyeColor = null;

    private ?Size $size = null;

    private string $description = '';

    private ListingStatus $status = ListingStatus::Available;

    private bool $isNeutered = false;

    private bool $hasMicrochip = false;

    private bool $isVaccinated = false;

    private ?int $publisherId = null;

    private ?DateTimeImmutable $createdAt = null;

    private ?DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): CatListing
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): CatListing
    {
        $this->name = $name;
        return $this;
    }

    public function getBreed(): Breed
    {
        return $this->breed;
    }

    public function setBreed(Breed $breed): CatListing
    {
        $this->breed = $breed;
        return $this;
    }

    public function getGender(): Gender
    {
        return $this->gender;
    }

    public function setGender(Gender $gender): CatListing
    {
        $this->gender = $gender;
        return $this;
    }

    public function getBirthDate(): ?DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?DateTimeImmutable $birthDate): CatListing
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getCoatColor(): ?CoatColor
    {
        return $this->coatColor;
    }

    public function setCoatColor(?CoatColor $coatColor): CatListing
    {
        $this->coatColor = $coatColor;
        return $this;
    }

    public function getFurLength(): ?FurLength
    {
        return $this->furLength;
    }

    public function setFurLength(?FurLength $furLength): CatListing
    {
        $this->furLength = $furLength;
        return $this;
    }

    public function getEyeColor(): ?EyeColor
    {
        return $this->eyeColor;
    }

    public function setEyeColor(?EyeColor $eyeColor): CatListing
    {
        $this->eyeColor = $eyeColor;
        return $this;
    }

    public function getSize(): ?Size
    {
        return $this->size;
    }

    public function setSize(?Size $size): CatListing
    {
        $this->size = $size;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): CatListing
    {
        $this->description = $description;
        return $this;
    }

    public function getStatus(): ListingStatus
    {
        return $this->status;
    }

    public function setStatus(ListingStatus $status): CatListing
    {
        $this->status = $status;
        return $this;
    }

    public function isNeutered(): bool
    {
        return $this->isNeutered;
    }

    public function setIsNeutered(bool $isNeutered): CatListing
    {
        $this->isNeutered = $isNeutered;
        return $this;
    }

    public function isHasMicrochip(): bool
    {
        return $this->hasMicrochip;
    }

    public function setHasMicrochip(bool $hasMicrochip): CatListing
    {
        $this->hasMicrochip = $hasMicrochip;
        return $this;
    }

    public function isVaccinated(): bool
    {
        return $this->isVaccinated;
    }

    public function setIsVaccinated(bool $isVaccinated): CatListing
    {
        $this->isVaccinated = $isVaccinated;
        return $this;
    }

    public function getPublisherId(): ?int
    {
        return $this->publisherId;
    }

    public function setPublisherId(?int $publisherId): CatListing
    {
        $this->publisherId = $publisherId;
        return $this;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTimeImmutable $createdAt): CatListing
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?DateTimeImmutable $updatedAt): CatListing
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getAge(): ?\DateInterval {
        if (!$this->birthDate) {
            return null;
        }

        try {
            $dob = new \DateTime($this->birthDate);
            $now = new \DateTime();
            return $now->diff($dob);
        } catch (\Exception $e) {
            return null;
        }
    }
}