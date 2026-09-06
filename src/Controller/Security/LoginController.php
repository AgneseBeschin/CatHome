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
            header('Location: ' . u('/'));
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

        $backUrl = $_SESSION['auth_back_url'] ?? u('/');

        echo View::render('security/login.php', [
            'pageTitle'        => 'Accedi',
            'headerActiveItem' => HeaderItem::Login,
            'error'            => $error,
            'success'          => $success,
            'backUrl'          => $backUrl,
        ]);
    }

    private function handlePost(): void
    {
        $email    = $this->text($_POST['email'] ?? null);
        $password = $this->rawString($_POST['password'] ?? null);

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Compila tutti i campi.';
            header('Location: ' . u('/login'));
            exit;
        }

        $authenticator = new Authenticator();
        if ($authenticator->attempt($email, $password)) {
            $targetUrl = $_SESSION['auth_back_url'] ?? u('/');
            unset($_SESSION['auth_back_url']);
            header('Location: ' . $targetUrl);
            exit;
        }

        // Un solo messaggio per "utente inesistente" e "password errata": distinguerli direbbe
        // a chi prova le credenziali quali account esistono (enumerazione degli utenti).
        $_SESSION['login_error'] = 'Credenziali non valide.';
        header('Location: ' . u('/login'));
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
            if ($path !== u('/login') && $path !== u('/registrazione')) {
                $_SESSION['auth_back_url'] = $referer;
                return;
            }
        }

        if (!isset($_SESSION['auth_back_url'])) {
            $_SESSION['auth_back_url'] = u('/');
        }
    }

    // is_string: con email[]=x il POST produce un array e trim() andrebbe in errore fatale
    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    // niente trim: tagliare gli spazi di una password ne cambierebbe il valore. is_string basta
    // a impedire il TypeError di Authenticator::attempt() se password arriva come array
    private function rawString(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }
}
