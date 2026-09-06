<?php

namespace App\Presenter;

use App\Entity\CatListing;
use App\Enum\CatListing\Breed;
use App\Enum\CatListing\CoatColor;
use App\Enum\CatListing\EyeColor;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\Size;
use App\Enum\CatListing\ListingStatus;
use DateTime;
use DateTimeImmutable;
use Exception;

class CatListingPresenter
{
    public static function getCatFromRow($row): CatListing
    {
        $cat = new CatListing();
        $cat->setId((int) $row['id'])
            ->setName($row['nome'])
            ->setBreed(Breed::from($row['razza']))
            ->setGender(Gender::from($row['sesso']))
            ->setBirthDate(new DateTimeImmutable($row['data_nascita']))
            // manto, pelo, occhi e taglia sono colonne nullable: senza tryFrom un NULL fa esplodere l'enum
            ->setCoatColor(CoatColor::tryFrom($row['manto'] ?? ''))
            ->setFurLength(FurLength::tryFrom($row['pelo'] ?? ''))
            ->setEyeColor(EyeColor::tryFrom($row['occhi'] ?? ''))
            ->setSize(Size::tryFrom($row['taglia'] ?? ''))
            ->setDescription($row['descrizione'])
            ->setStatus(ListingStatus::from($row['status']))
            ->setIsNeutered((bool) $row['sterilizzazione'])
            ->setHasMicrochip((bool) $row['microchip'])
            ->setIsVaccinated((bool) $row['vaccino'])
            ->setPublisherId((int) $row['id_utente_inseritore'])
            ->setCreatedAt(new DateTimeImmutable($row['data_creazione']))
            ->setUpdatedAt(new DateTimeImmutable($row['data_modifica']));

        return $cat;
    }
    public static function calculateAge(DateTimeImmutable $birthDate): string {
        try {
            $now = new DateTime();
            $diff = $now->diff($birthDate);

            if ($diff->y > 0) {
                return $diff->y . ($diff->y == 1 ? " anno" : " anni");
            } elseif ($diff->m > 0) {
                return $diff->m . ($diff->m == 1 ? " mese" : " mesi");
            } else {
                return "Appena nato";
            }
        } catch (Exception $e) {
            return "Età sconosciuta";
        }
    }

    public static function getGenderIcon(Gender $gender): string {
        return $gender == Gender::Male ? '&#9794;' : '&#9792;';
    }

    public static function getGenderClass(Gender $gender): string {
        return $gender == Gender::Male ? 'gender-male' : 'gender-female';
    }

    public function getAgeCategory(DateTime|DateTimeImmutable $birthDate): string
    {
        try {
            $now = new DateTime();
            $years = $now->diff($birthDate)->y;

            if ($years < 1) return 'cucciolo';
            if ($years < 8) return 'adulto';
            return 'senior';
        } catch (Exception $e) {
            return 'adulto';
        }
    }
}