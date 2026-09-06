<?php

namespace App\Enum;

enum AdminNavItem: string
{
    case Dashboard = 'dashboard';
    case Leads = 'leads';
    case Gatti = 'gatti';
    case AdoptionRequests = 'richieste-adozione';
}
