<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Security\Authenticator;
use App\Repository\UserRepository;

class LoginController
{
    private UserRepository $userRepository;

    public function __construct(){
        $this->userRepository = new UserRepository();
    }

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

        $this->storeBackUrl();

        $error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : null;
        unset($_SESSION['login_error']);

        $success = isset($_GET['registered']) ? 'Registrazione completata. Accedi con le tue credenziali.' : null;

        $backUrl = $_SESSION['auth_back_url'] ?? '/';

        echo View::render('security/login.php', [
            'pageTitle'        => 'Accedi',
            'headerActiveItem' => HeaderItem::Home,
            'error'            => $error,
            'success'          => $success,
            'backUrl'          => $backUrl,
        ]);
    }

    private function handlePost(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Compila tutti i campi.';
            header('Location: /login');
            exit;
        }

        $user = $this->userRepository->findByEmailOrUsername($email);

        if ($user === null) {
            $_SESSION['login_error'] = 'Utente non registrato.';
            header('Location: /login');
            exit;
        }

        $authenticator = new Authenticator();
        if ($authenticator->attempt($email, $password)) {
            $targetUrl = $_SESSION['auth_back_url'] ?? '/';
            unset($_SESSION['auth_back_url']);
            header('Location: ' . $targetUrl);
            exit;
        }

        $_SESSION['login_error'] = 'La password inserita non è corretta.';
        header('Location: /login');
        exit;
    }

    private function storeBackUrl(): void
    {
        if (isset($_SESSION['login_error'])) {
            return;
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $host    = $_SERVER['HTTP_HOST'] ?? '';

        if ($referer !== '' && str_contains($referer, $host)) {
            $path = parse_url($referer, PHP_URL_PATH);
            if ($path !== '/login' && $path !== '/registrazione') {
                $_SESSION['auth_back_url'] = $referer;
                return;
            }
        }

        if (!isset($_SESSION['auth_back_url'])) {
            $_SESSION['auth_back_url'] = '/';
        }
    }
}
