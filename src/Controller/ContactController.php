<?php

namespace App\Controller;

use App\Core\View;
use App\Entity\Lead;
use App\Entity\User;
use App\Enum\HeaderItem;
use App\Enum\CatListing\ListingStatus;
use App\Repository\CatListingRepository;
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
                'pageTitle'        => 'Contattaci',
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

        $subject = $this->text($_GET['subject'] ?? null);
        if ($subject !== '') {
            if (str_starts_with($subject, 'Info ')) {
                $catName = trim(substr($subject, 5));

                $catRepo = new CatListingRepository();
                $cat = $catRepo->getCatByName($catName);

                // se il gatto non esiste o non è disponibile, reindirizza a /gatti
                if ($cat === null || $cat->getStatus() !== ListingStatus::Available) {
                    header('Location: ' . u('/gatti'));
                    exit;
                }
            }

            $old['messaggio'] = $subject;
        }

        

        echo View::render('contact/form.php', [
            'pageTitle'        => 'Contattaci',
            'headerActiveItem' => HeaderItem::Contact,
            'errors'           => [],
            'old'              => $old,
            'isLoggedIn'       => $isLoggedIn,
            'success'          => false,
        ]);
    }

    private function handlePost(bool $isLoggedIn, ?User $account): void
    {
        $nome      = $this->text($_POST['nome'] ?? null);
        $cognome   = $this->text($_POST['cognome'] ?? null);
        $email     = $this->text($_POST['email'] ?? null);
        $telefono  = $this->text($_POST['telefono'] ?? null);
        $messaggio = $this->text($_POST['messaggio'] ?? null);

        $old = compact('nome', 'cognome', 'email', 'telefono', 'messaggio');

        $errors = [];

        if (!$isLoggedIn) {
            if ($nome === '' || $cognome === '' || $email === '' || $telefono === '' || $messaggio === '') {
                $errors[] = 'Per favore, compila tutti i campi richiesti.';
            }
        } else {
            $nome      = $nome !== '' ? $nome : $account->getName();
            $cognome   = $cognome !== '' ? $cognome : $account->getSurname();
            $email     = $email !== '' ? $email : $account->getEmail();
            $telefono  = $telefono !== '' ? $telefono : ($account->getTelephone() ?? '');

            if ($messaggio === '') {
                $errors[] = 'Scrivi un messaggio prima di inviare.';
            }
        }

        // mb_strlen e non strlen: le colonne contano caratteri, non byte. Senza questi limiti
        // l'INSERT fallisce con mysqli_sql_exception (il DB gira in STRICT_TRANS_TABLES)
        if (empty($errors)) {
            if (mb_strlen($nome) > 50) {
                $errors[] = 'Il nome non può superare i 50 caratteri.';
            }
            if (mb_strlen($cognome) > 50) {
                $errors[] = 'Il cognome non può superare i 50 caratteri.';
            }
            if (mb_strlen($email) > 100) {
                $errors[] = 'L\'email non può superare i 100 caratteri.';
            }
            if (mb_strlen($messaggio) > 2000) {
                $errors[] = 'Il messaggio non può superare i 2000 caratteri.';
            }
            // stesso criterio del profilo (ProfileEditController::validateFields): campo
            // facoltativo per l'utente autenticato, quindi si valida solo se compilato.
            // Il {6,20} copre anche il limite della colonna varchar(20)
            if ($telefono !== '' && !preg_match('/^[0-9+\s().\/-]{6,20}$/', $telefono)) {
                $errors[] = 'Il telefono può contenere solo cifre e i simboli + ( ) . / -, da 6 a 20 caratteri.';
            }
        }

        if (empty($errors) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email non valida.';
        }

        if (!empty($errors)) {
            echo View::render('contact/form.php', [
                'pageTitle'        => 'Contattaci',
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

        header('Location: ' . u('/contatti') . '?success=1');
        exit;
    }

    // is_string: un campo mandato come nome[]=x/subject[]=x produce un array e trim() andrebbe in errore fatale
    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
