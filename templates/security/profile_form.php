<?php

/** @var \App\Entity\User $user */
/** @var string[] $errors */
/** @var array $old */

$esc = fn(?string $s): string => htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');

/* $old arriva grezzo da $_POST, quindi ogni valore va normalizzato prima dell'uso */
$fromOld = fn(string $key): ?string => is_scalar($old[$key] ?? null) ? (string) $old[$key] : null;

$nome        = $fromOld('nome')         ?? $user->getName();
$cognome     = $fromOld('cognome')      ?? $user->getSurname();
$dataNascita = $fromOld('data_nascita') ?? $user->getBirthDate()?->format('Y-m-d') ?? '';
$telefono    = $fromOld('telefono')     ?? $user->getTelephone() ?? '';
$cf          = $fromOld('cf')           ?? $user->getTaxCode() ?? '';
$numFamiglia = $fromOld('num_famiglia') ?? (string) ($user->getFamilyMembers() ?? '');

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container">

    <div class="profile-wrapper">
        <div class="adoption-card profile-form-card">

            <h1 class="profile-form-title">Modifica profilo</h1>

            <?php if (!empty($errors)): ?>
                <div class="login-error" role="alert">
                    <?php foreach ($errors as $err): ?>
                        <p><?= $esc($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= u('/profilo/modifica') ?>">

                <fieldset class="profile-fieldset">
                    <legend>Dati personali</legend>

                    <div class="adoption-field">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" maxlength="50"
                               value="<?= $esc($nome) ?>" autocomplete="given-name" required="required"/>
                    </div>

                    <div class="adoption-field">
                        <label for="cognome">Cognome</label>
                        <input type="text" id="cognome" name="cognome" maxlength="50"
                               value="<?= $esc($cognome) ?>" autocomplete="family-name" required="required"/>
                    </div>

                    <div class="adoption-field">
                        <label for="data_nascita">Data di nascita</label>
                        <input type="date" id="data_nascita" name="data_nascita"
                               value="<?= $esc($dataNascita) ?>" autocomplete="bday"/>
                    </div>

                    <div class="adoption-field">
                        <label for="num_famiglia">Persone nel nucleo familiare</label>
                        <input type="number" id="num_famiglia" name="num_famiglia" min="1" max="255"
                               value="<?= $esc($numFamiglia) ?>"/>
                    </div>

                    <div class="adoption-field">
                        <label for="cf">Codice fiscale</label>
                        <input type="text" id="cf" name="cf" maxlength="16" value="<?= $esc($cf) ?>"
                               aria-describedby="cf-hint"/>
                    </div>
                    <p class="admin-form-hint" id="cf-hint">
                        16 caratteri alfanumerici. Lascia vuoto se preferisci non indicarlo.
                    </p>
                </fieldset>

                <fieldset class="profile-fieldset">
                    <legend>Contatti</legend>

                    <div class="adoption-field">
                        <label for="telefono">Telefono</label>
                        <input type="tel" id="telefono" name="telefono" maxlength="20"
                               pattern="[0-9+\s\(\)\.\/\-]{6,20}"
                               title="Solo cifre e i simboli + ( ) . / -, da 6 a 20 caratteri."
                               value="<?= $esc($telefono) ?>" autocomplete="tel"/>
                    </div>

                    <div class="adoption-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" value="<?= $esc($user->getUsername()) ?>"
                               autocomplete="username" readonly="readonly" aria-describedby="locked-hint"/>
                    </div>

                    <div class="adoption-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?= $esc($user->getEmail()) ?>"
                               autocomplete="email" readonly="readonly" aria-describedby="locked-hint"/>
                    </div>
                    <p class="admin-form-hint" id="locked-hint">
                        Username ed email non sono modificabili da qui: scrivi al
                        <a href="<?= u('/contatti') ?>">gattile</a> per cambiarli.
                    </p>
                </fieldset>

                <fieldset class="profile-fieldset">
                    <legend>Sicurezza</legend>

                    <p class="admin-form-hint" id="password-hint">
                        Lascia i tre campi vuoti per non cambiare la password.
                        La nuova password deve essere di almeno 8 caratteri.
                    </p>

                    <div class="adoption-field">
                        <label for="password_attuale">Password attuale</label>
                        <input type="password" id="password_attuale" name="password_attuale"
                               autocomplete="current-password" aria-describedby="password-hint"/>
                    </div>

                    <div class="adoption-field">
                        <label for="nuova_password">Nuova password</label>
                        <input type="password" id="nuova_password" name="nuova_password"
                               minlength="8" autocomplete="new-password"/>
                    </div>

                    <div class="adoption-field">
                        <label for="conferma_password">Conferma nuova password</label>
                        <input type="password" id="conferma_password" name="conferma_password"
                               minlength="8" autocomplete="new-password"/>
                    </div>
                </fieldset>

                <div class="adoption-actions">
                    <a href="<?= u('/profilo') ?>" class="reset-filter-action">Annulla</a>
                    <button type="submit" class="btn-form-save">Salva</button>
                </div>

            </form>

        </div>
    </div>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
