<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Security\Authenticator;

class LoginController
{
    public function __invoke(): void
    {
        if (Authenticator::check()) {
            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
            return;
        }

        echo View::render('security/login.php', [
            'headerActiveItem' => HeaderItem::Home,
            'error'            => null,
            'success'          => isset($_GET['registered']) ? 'Registrazione completata. Accedi con le tue credenziali.' : null,
        ]);
    }

    private function handlePost(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            echo View::render('security/login.php', [
                'headerActiveItem' => HeaderItem::Home,
                'error'            => 'Compila tutti i campi.',
            ]);
            return;
        }

        $authenticator = new Authenticator();
        if ($authenticator->attempt($email, $password)) {
            header('Location: /');
            exit;
        }

        echo View::render('security/login.php', [
            'headerActiveItem' => HeaderItem::Home,
            'error'            => 'Credenziali non valide.',
        ]);
    }
}
