<?php

namespace App\Entity;

class Photo
{
    private ?int $id;

    private int $idListing;

    private ?string $path;

    private ?string $altText;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Photo
    {
        $this->id = $id;
        return $this;
    }

    public function getIdListing(): int
    {
        return $this->idListing;
    }

    public function setIdListing(int $idListing): Photo
    {
        $this->idListing = $idListing;
        return $this;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): Photo
    {
        $this->path = $path;
        return $this;
    }

    public function getAltText(): ?string
    {
        return $this->altText;
    }

    public function setAltText(?string $altText): Photo
    {
        $this->altText = $altText;
        return $this;
    }


}