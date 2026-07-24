<?php

namespace App\Enum\CatListing;

enum ListingStatus: string
{
    case Available = 'disponibile';
    case Unavailable = 'non disponibile';
    case Adopted = 'adottato';
}