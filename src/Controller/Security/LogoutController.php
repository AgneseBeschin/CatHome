<?php

namespace App\Controller\Security;

use App\Security\Authenticator;

class LogoutController
{
    public function __invoke(): void
    {
        Authenticator::logout();
        header('Location: ' . u('/'));
        exit;
    }
}
