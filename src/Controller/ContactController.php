<?php

namespace App\Controller;

use App\Core\View;
use App\Entity\Lead;
use App\Entity\User;
use App\Enum\HeaderItem;
use App\Repository\LeadRepository;
use App\Repository\UserRepository;
use App\Security\Authenticator;

class ContactController
{
    public function __invoke(): void
    {
        $isLoggedIn = Authenticator::check();
        $account    = null;

        if ($isLoggedIn) {
            $account = (new UserRepository())->findById(Authenticator::id());
            if ($account === null) {
                $isLoggedIn = false;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->handleGet($isLoggedIn, $account);
            return;
        }

        $this->handlePost($isLoggedIn, $account);
    }

    private function handleGet(bool $isLoggedIn, ?User $account): void
    {
        if (($_GET['success'] ?? null) === '1') {
            echo View::render('contact/form.php', [
                'headerActiveItem' => HeaderItem::Contact,
                'errors'           => [],
                'old'              => [],
                'isLoggedIn'       => $isLoggedIn,
                'success'          => true,
            ]);
            return;
        }

        if ($isLoggedIn) {
            $old = [
                'nome'      => $account->getName(),
                'cognome'   => $account->getSurname(),
                'email'     => $account->getEmail(),
                'telefono'  => $account->getTelephone() ?? '',
                'messaggio' => '',
            ];
        } else {
            $old = [
                'nome'      => '',
                'cognome'   => '',
                'email'     => '',
                'telefono'  => '',
                'messaggio' => '',
            ];
        }

        if (!empty($_GET['subject'])) {
            $old['messaggio'] = trim($_GET['subject']);
        }

        echo View::render('contact/form.php', [
            'headerActiveItem' => HeaderItem::Contact,
            'errors'           => [],
            'old'              => $old,
            'isLoggedIn'       => $isLoggedIn,
            'success'          => false,
        ]);
    }

    private function handlePost(bool $isLoggedIn, ?User $account): void
    {
        $nome      = trim($_POST['nome'] ?? '');
        $cognome   = trim($_POST['cognome'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $telefono  = trim($_POST['telefono'] ?? '');
        $messaggio = trim($_POST['messaggio'] ?? '');

        $old = compact('nome', 'cognome', 'email', 'telefono', 'messaggio');

        $errors = [];

        if (!$isLoggedIn) {
            if ($nome === '' || $cognome === '' || $email === '' || $telefono === '' || $messaggio === '') {
                $errors[] = 'Tutti i campi sono obbligatori.';
            }
        } else {
            $nome      = $nome !== '' ? $nome : $account->getName();
            $cognome   = $cognome !== '' ? $cognome : $account->getSurname();
            $email     = $email !== '' ? $email : $account->getEmail();
            $telefono  = $telefono !== '' ? $telefono : ($account->getTelephone() ?? '');

            if ($messaggio === '') {
                $errors[] = 'Tutti i campi sono obbligatori.';
            }
        }

        if (empty($errors) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email non valida.';
        }

        if (!empty($errors)) {
            echo View::render('contact/form.php', [
                'headerActiveItem' => HeaderItem::Contact,
                'errors'           => $errors,
                'old'              => $old,
                'isLoggedIn'       => $isLoggedIn,
                'success'          => false,
            ]);
            return;
        }

        $lead = (new Lead())
            ->setName($nome)
            ->setSurname($cognome)
            ->setEmail($email)
            ->setTelephone($telefono)
            ->setMessage($messaggio);

        (new LeadRepository())->insert($lead);

        header('Location: /contatti?success=1');
        exit;
    }
}
