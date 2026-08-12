<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Entity\User;
use App\Enum\HeaderItem;
use App\Repository\UserRepository;
use App\Security\Authenticator;

class RegisterController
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

        $this->storeBackUrl();
        $errors = $_SESSION['register_errors'] ?? [];
        $old    = $_SESSION['register_old'] ?? [];
        unset($_SESSION['register_errors'], $_SESSION['register_old']);
        $backUrl = $_SESSION['auth_back_url'] ?? '/';
        
        echo View::render('security/register.php', [
            'pageTitle'        => 'Registrati',
            'headerActiveItem' => HeaderItem::Home,
            'errors'           => $errors,
            'old'              => $old,
            'backUrl'          => $backUrl,
        ]);
    }

    private function handlePost(): void
    {
        $username     = trim($_POST['username'] ?? '');
        $nome         = trim($_POST['nome'] ?? '');
        $cognome      = trim($_POST['cognome'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $password     = $_POST['password'] ?? '';
        $confPassword = $_POST['conferma_password'] ?? '';

        $errors = [];
        $old    = compact('username', 'nome', 'cognome', 'email');

        if ($username === '' || $nome === '' || $cognome === '' || $email === '' || $password === '' || $confPassword === '') {
            $errors[] = 'Tutti i campi sono obbligatori.';
        }

        if (empty($errors) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email non valida.';
        }

        if (empty($errors) && $password !== $confPassword) {
            $errors[] = 'Le password non coincidono.';
        }

        $repo = new UserRepository();

        if (empty($errors) && $repo->existsByUsername($username)) {
            $errors[] = 'Username già in uso.';
        }

        if (empty($errors) && $repo->findByEmail($email) !== null) {
            $errors[] = 'Email già registrata.';
        }

        if (!empty($errors)) {
            $_SESSION['register_errors'] = $errors;
            $_SESSION['register_old']    = $old;
            header('Location: /registrazione');
            exit;
        }

        $user = (new User())
            ->setUsername($username)
            ->setName($nome)
            ->setSurname($cognome)
            ->setEmail($email)
            ->setPassword(password_hash($password, PASSWORD_ARGON2ID))
            ->setRole('user');

        $repo->create($user);

        header('Location: /login?registered=1');
        exit;
    }

    private function storeBackUrl(): void
    {
        if (!empty($_SESSION['register_errors'])) {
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
