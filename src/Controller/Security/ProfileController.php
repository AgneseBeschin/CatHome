<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Repository\AdoptionRequestRepository;
use App\Repository\UserRepository;
use App\Security\Authenticator;

class ProfileController
{
    public function __invoke(): void
    {
        if (!Authenticator::check()) {
            header('Location: ' . u('/login'));
            exit;
        }

        $user = (new UserRepository())->findById(Authenticator::id());

        // la sessione può sopravvivere alla cancellazione dell'utente dal database
        if (!$user) {
            Authenticator::logout();
            header('Location: ' . u('/login'));
            exit;
        }

        echo View::render('security/profile.php', [
            'pageTitle'        => 'Il mio Profilo',
            'headerActiveItem' => HeaderItem::Home,
            'user'             => $user,
            'saved'            => isset($_GET['saved']),
            // le richieste sono filtrate per id_utente nella query, non nel template
            'requests'         => (new AdoptionRequestRepository())->findByUser($user->getId()),
        ]);
    }
}
