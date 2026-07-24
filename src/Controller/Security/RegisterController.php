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

        echo View::render('security/register.php', [
            'headerActiveItem' => HeaderItem::Home,
            'errors'           => [],
            'old'              => [],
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
            echo View::render('security/register.php', [
                'headerActiveItem' => HeaderItem::Home,
                'errors'           => $errors,
                'old'              => $old,
            ]);
            return;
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
}
