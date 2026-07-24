<?php

namespace App\Enum\CatListing;

enum Breed: string
{
    case European = 'europeo';
    case Siamese = 'siamese';
    case Persian = 'persiano';
    case MaineCoon = 'maine coon';
    case Siberian = 'siberiano';
    case MixedBreed = 'meticcio';
    case Other = 'altro';
    case Unknown = 'sconosciuta';
}