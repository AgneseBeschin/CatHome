<?php

namespace App\Enum;

enum AdoptionStatus: string
{
    case Pending = 'pendente';
    case Accepted = 'accettata';
    case Rejected = 'rifiutata';
}