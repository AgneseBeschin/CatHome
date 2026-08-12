<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Security\Authenticator;

class ProfileController
{
    public function __invoke(): void
    {
        if (!Authenticator::check()) {
            header('Location: /login');
            exit;
        }

        echo View::render('security/profile.php', [
            'pageTitle'        => 'Il mio Profilo',
            'headerActiveItem' => HeaderItem::Home,
        ]);
    }
}
