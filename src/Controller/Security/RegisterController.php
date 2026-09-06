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
            header('Location: ' . u('/'));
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
        $backUrl = $_SESSION['auth_back_url'] ?? u('/');
        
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
        $username     = $this->text($_POST['username'] ?? null);
        $nome         = $this->text($_POST['nome'] ?? null);
        $cognome      = $this->text($_POST['cognome'] ?? null);
        $email        = $this->text($_POST['email'] ?? null);
        $password     = $this->rawString($_POST['password'] ?? null);
        $confPassword = $this->rawString($_POST['conferma_password'] ?? null);

        $errors = [];
        $old    = compact('username', 'nome', 'cognome', 'email');

        if ($username === '' || $nome === '' || $cognome === '' || $email === '' || $password === '' || $confPassword === '') {
            $errors[] = 'Tutti i campi sono obbligatori.';
        }

        // mb_strlen e non strlen: le colonne contano caratteri, non byte. Senza questi limiti
        // l'INSERT fallisce con mysqli_sql_exception (il DB gira in STRICT_TRANS_TABLES)
        if (empty($errors)) {
            if (mb_strlen($username) > 30) {
                $errors[] = 'L\'username non può superare i 30 caratteri.';
            }
            if (mb_strlen($nome) > 50) {
                $errors[] = 'Il nome non può superare i 50 caratteri.';
            }
            if (mb_strlen($cognome) > 50) {
                $errors[] = 'Il cognome non può superare i 50 caratteri.';
            }
            if (mb_strlen($email) > 100) {
                $errors[] = 'L\'email non può superare i 100 caratteri.';
            }
        }

        if (empty($errors) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email non valida.';
        }

        // stessa soglia del cambio password nel profilo, presa dalla stessa costante: senza
        // questo ci si poteva registrare con 'a' e poi non riuscire più a cambiare la password.
        // Nessun massimo: la colonna contiene l'hash Argon2id, non la password in chiaro
        if (empty($errors) && mb_strlen($password) < ProfileEditController::MIN_PASSWORD_LENGTH) {
            $errors[] = 'La password deve essere di almeno ' . ProfileEditController::MIN_PASSWORD_LENGTH . ' caratteri.';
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
            header('Location: ' . u('/registrazione'));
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

        header('Location: ' . u('/login') . '?registered=1');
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
            if ($path !== u('/login') && $path !== u('/registrazione')) {
                $_SESSION['auth_back_url'] = $referer;
                return;
            }
        }

        if (!isset($_SESSION['auth_back_url'])) {
            $_SESSION['auth_back_url'] = u('/');
        }
    }

    // is_string: con username[]=x il POST produce un array e trim() andrebbe in errore fatale
    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    // niente trim: tagliare gli spazi di una password ne cambierebbe il valore. is_string basta
    // a impedire il TypeError di password_hash() se password/conferma_password arrivano come array
    private function rawString(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }
}
