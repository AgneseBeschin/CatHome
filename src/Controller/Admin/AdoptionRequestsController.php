<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\HeaderItem;
use App\Repository\AdoptionRequestRepository;
use App\Security\Authenticator;

class AdoptionRequestsController
{
    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: ' . u('/'));
            exit;
        }

        $repository = new AdoptionRequestRepository();
        $summaries  = $repository->getAllRequests();

        echo View::render('admin/adoption_requests.php', [
            'pageTitle'        => 'Richieste di Adozione',
            'summaries'        => $summaries,
            'headerActiveItem' => HeaderItem::Admin,
            'adminActiveItem'  => AdminNavItem::AdoptionRequests,
        ]);
    }
}
