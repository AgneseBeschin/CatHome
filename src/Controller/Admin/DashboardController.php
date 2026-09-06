<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\HeaderItem;
use App\Repository\CatListingRepository;
use App\Repository\LeadRepository;
use App\Repository\UserRepository;
use App\Security\Authenticator;

class DashboardController
{
    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: ' . u('/'));
            exit;
        }

        $catListingRepository = new CatListingRepository();
        $leadRepository       = new LeadRepository();
        $userRepository       = new UserRepository();

        echo View::render('admin/dashboard.php', [
            'pageTitle'         => 'Pannello di Amministrazione',
            'availableCatsCount' => $catListingRepository->countAvailable(),
            'leadsCount'         => $leadRepository->count(),
            'usersCount'         => $userRepository->count(),
            'headerActiveItem'   => HeaderItem::Admin,
            'adminActiveItem'    => AdminNavItem::Dashboard,
        ]);
    }
}
