<?php

namespace App\Controller\Security;

use App\Core\View;
use App\Entity\User;
use App\Enum\HeaderItem;
use App\Repository\UserRepository;
use App\Security\Authenticator;
use DateTime;

class ProfileEditController
{
    // public: la stessa soglia serve a RegisterController, così le due pagine non divergono
    public const MIN_PASSWORD_LENGTH = 8;

    public function __invoke(): void
    {
        if (!Authenticator::check()) {
            header('Location: ' . u('/login'));
            exit;
        }

        $repo = new UserRepository();
        $user = $repo->findById(Authenticator::id());

        // la sessione può sopravvivere alla cancellazione dell'utente dal database
        if (!$user) {
            Authenticator::logout();
            header('Location: ' . u('/login'));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost($repo, $user); // esce sempre con un redirect
        }

        $this->renderForm($user);
    }

    private function handlePost(UserRepository $repo, User $user): void
    {
        [$errors, $values] = self::validateFields($_POST);

        if ($values['cf'] !== null && $repo->existsByTaxCode($values['cf'], $user->getId())) {
            $errors[] = 'Questo codice fiscale è già associato a un altro account.';
        }

        $newPasswordHash = $this->validatePassword($user, $errors);

        if (!empty($errors)) {
            $_SESSION['profile_errors'] = $errors;
            $_SESSION['profile_old']    = $_POST;
            header('Location: ' . u('/profilo/modifica'));
            exit;
        }

        $user->setName($values['nome'])
             ->setSurname($values['cognome'])
             ->setBirthDate($values['data_nascita'] === null ? null : new DateTime($values['data_nascita']))
             ->setTelephone($values['telefono'])
             ->setTaxCode($values['cf'])
             ->setFamilyMembers($values['num_famiglia']);

        if (!$repo->update($user) || ($newPasswordHash !== null && !$repo->updatePassword($user->getId(), $newPasswordHash))) {
            $_SESSION['profile_errors'] = ['Salvataggio non riuscito. Riprova.'];
            $_SESSION['profile_old']    = $_POST;
            header('Location: ' . u('/profilo/modifica'));
            exit;
        }

        // l'header mostra nome e cognome dalla sessione: senza questo resterebbero quelli vecchi
        $_SESSION['user_name']    = $user->getName();
        $_SESSION['user_surname'] = $user->getSurname();

        header('Location: ' . u('/profilo') . '?saved=1');
        exit;
    }

    /**
     * Non tocca il database: l'unicità del codice fiscale si verifica in handlePost().
     *
     * @param  array<string,mixed> $input campi grezzi da $_POST
     * @return array{0: string[], 1: array{nome: string, cognome: string, data_nascita: ?string, telefono: ?string, cf: ?string, num_famiglia: ?int}}
     */
    public static function validateFields(array $input): array
    {
        $errors = [];

        $nome    = self::text($input['nome'] ?? null);
        $cognome = self::text($input['cognome'] ?? null);

        if ($nome === '') {
            $errors[] = 'Il nome è obbligatorio.';
        } elseif (mb_strlen($nome) > 50) {
            $errors[] = 'Il nome non può superare i 50 caratteri.';
        }

        if ($cognome === '') {
            $errors[] = 'Il cognome è obbligatorio.';
        } elseif (mb_strlen($cognome) > 50) {
            $errors[] = 'Il cognome non può superare i 50 caratteri.';
        }

        $dataNascita = self::optionalText($input['data_nascita'] ?? null);
        if ($dataNascita !== null) {
            $parsed = DateTime::createFromFormat('Y-m-d', $dataNascita);
            if (!$parsed || $parsed->format('Y-m-d') !== $dataNascita) {
                $errors[]    = 'La data di nascita non è valida.';
                $dataNascita = null;
            } elseif ($parsed > new DateTime()) {
                $errors[]    = 'La data di nascita non può essere nel futuro.';
                $dataNascita = null;
            }
        }

        $telefono = self::optionalText($input['telefono'] ?? null);
        if ($telefono !== null && !preg_match('/^[0-9+\s().\/-]{6,20}$/', $telefono)) {
            $errors[] = 'Il telefono può contenere solo cifre e i simboli + ( ) . / -, da 6 a 20 caratteri.';
            $telefono = null;
        }

        // maiuscolo: la colonna è UNIQUE, in minuscolo lo stesso codice entrerebbe come duplicato
        $cf = self::optionalText($input['cf'] ?? null);
        $cf = $cf === null ? null : strtoupper($cf);
        if ($cf !== null && !preg_match('/^[A-Z0-9]{16}$/', $cf)) {
            $errors[] = 'Il codice fiscale deve essere di 16 caratteri alfanumerici.';
            $cf       = null;
        }

        $numFamiglia = self::optionalText($input['num_famiglia'] ?? null);
        if ($numFamiglia !== null) {
            // il limite alto è quello della colonna, TINYINT UNSIGNED
            $numFamiglia = filter_var($numFamiglia, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 255]]);
            if ($numFamiglia === false) {
                $errors[]    = 'Il numero di persone del nucleo familiare deve essere compreso tra 1 e 255.';
                $numFamiglia = null;
            }
        }

        return [$errors, [
            'nome'         => $nome,
            'cognome'      => $cognome,
            'data_nascita' => $dataNascita,
            'telefono'     => $telefono,
            'cf'           => $cf,
            'num_famiglia' => $numFamiglia,
        ]];
    }

    /**
     * I tre campi password vuoti significano "lascia invariata". Appena uno è compilato
     * si richiede il set completo, con la password attuale a conferma dell'identità.
     *
     * @param  string[] $errors raccoglie i messaggi da mostrare sul form
     * @return string|null hash della nuova password, null se non va cambiata
     */
    private function validatePassword(User $user, array &$errors): ?string
    {
        $current = self::rawString($_POST['password_attuale'] ?? null);
        $new     = self::rawString($_POST['nuova_password'] ?? null);
        $confirm = self::rawString($_POST['conferma_password'] ?? null);

        if ($current === '' && $new === '' && $confirm === '') {
            return null;
        }

        if ($current === '' || $new === '' || $confirm === '') {
            $errors[] = 'Per cambiare la password compila tutti e tre i campi.';
            return null;
        }

        if (!password_verify($current, $user->getPassword())) {
            $errors[] = 'La password attuale non è corretta.';
            return null;
        }

        if (mb_strlen($new) < self::MIN_PASSWORD_LENGTH) {
            $errors[] = 'La nuova password deve essere di almeno ' . self::MIN_PASSWORD_LENGTH . ' caratteri.';
            return null;
        }

        if ($new !== $confirm) {
            $errors[] = 'Le due nuove password non coincidono.';
            return null;
        }

        return password_hash($new, PASSWORD_ARGON2ID);
    }

    private function renderForm(User $user): void
    {
        $errors = $_SESSION['profile_errors'] ?? [];
        $old    = $_SESSION['profile_old'] ?? [];
        unset($_SESSION['profile_errors'], $_SESSION['profile_old']);

        echo View::render('security/profile_form.php', [
            'pageTitle'        => 'Modifica profilo',
            'headerActiveItem' => HeaderItem::Home,
            'user'             => $user,
            'errors'           => $errors,
            'old'              => $old,
            'breadcrumbs'      => [
                ['href' => u('/profilo'), 'label' => 'Il mio profilo'],
                ['href' => '', 'label' => 'Modifica'],
            ],
        ]);
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    // niente trim: gli spazi fanno parte della password. is_string evita il TypeError se arriva un array
    private static function rawString(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    // confronto esplicito e non `?: null`: "0" va rifiutato da num_famiglia, non ignorato
    private static function optionalText(mixed $value): ?string
    {
        $text = self::text($value);
        return $text === '' ? null : $text;
    }
}
