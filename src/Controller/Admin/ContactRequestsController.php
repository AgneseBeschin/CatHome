<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\HeaderItem;
use App\Repository\LeadRepository;
use App\Security\Authenticator;

class ContactRequestsController
{
    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: ' . u('/'));
            exit;
        }

        $leadRepository = new LeadRepository();

        echo View::render('admin/contact_requests.php', [
            'pageTitle'        => 'Richieste di Contatto',
            'leads'            => $leadRepository->getAll(),
            'headerActiveItem' => HeaderItem::Admin,
            'adminActiveItem'  => AdminNavItem::Leads,
        ]);
    }
}
