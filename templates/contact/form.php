<?php
/** @var array $old */
/** @var array $errors */
/** @var bool $isLoggedIn */
/** @var bool $success */

$bodyClass = 'contact-body';
require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container contact-wrapper">

    <div class="contact-hero">
        <div class="contact-hero-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <h1>Contattaci</h1>
        <p>Hai una domanda, una curiosità o vuoi semplicemente salutarci? Scrivici e ti risponderemo al più presto.</p>
    </div>

    <?php if ($success): ?>

        <div class="contact-card contact-success">
            <div class="contact-success-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            <h2>Messaggio inviato!</h2>
            <p>Grazie per averci contattato. Ti risponderemo il prima possibile.</p>
        </div>

    <?php else: ?>

        <div class="contact-card">

            <?php if (!empty($errors)): ?>
                <div class="contact-error" role="alert">
                    <?php foreach ($errors as $err): ?>
                        <p><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= u('/contatti') ?>">

                <div class="contact-grid">

                    <div class="contact-field">
                        <label for="nome">Nome</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Il tuo nome"
                            maxlength="50"
                            value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="given-name"
                            <?= !$isLoggedIn ? 'required="required"' : '' ?>
                        />
                    </div>

                    <div class="contact-field">
                        <label for="cognome">Cognome</label>
                        <input
                            type="text"
                            id="cognome"
                            name="cognome"
                            placeholder="Il tuo cognome"
                            maxlength="50"
                            value="<?= htmlspecialchars($old['cognome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="family-name"
                            <?= !$isLoggedIn ? 'required="required"' : '' ?>
                        />
                    </div>

                    <div class="contact-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nome@esempio.it"
                            maxlength="100"
                            value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="email"
                            <?= !$isLoggedIn ? 'required="required"' : '' ?>
                        />
                    </div>

                    <div class="contact-field">
                        <label for="telefono">Telefono</label>
                        <input
                            type="tel"
                            id="telefono"
                            name="telefono"
                            placeholder="+39 ..."
                            inputmode="tel"
                            maxlength="20"
                            pattern="[0-9+\s\(\)\.\/\-]{6,20}"
                            title="Solo cifre e i simboli + ( ) . / -, da 6 a 20 caratteri."
                            value="<?= htmlspecialchars($old['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="tel"
                            aria-describedby="telefono-hint"
                            <?= !$isLoggedIn ? 'required="required"' : '' ?>
                        />
                        <p class="admin-form-hint" id="telefono-hint">
                            Solo cifre e i simboli + ( ) . / -, da 6 a 20 caratteri.
                        </p>
                    </div>

                    <div class="contact-field full-width">
                        <label for="messaggio">Messaggio</label>
                        <textarea
                            id="messaggio"
                            name="messaggio"
                            rows="5"
                            placeholder="Raccontaci come possiamo aiutarti..."
                            maxlength="2000"
                            required="required"
                        ><?= htmlspecialchars($old['messaggio'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                </div>

                <button type="submit" class="contact-submit">
                    Invia messaggio
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>

            </form>

        </div>

    <?php endif; ?>

    <div class="contact-quick">
        <div class="contact-quick-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span><strong>Tel:</strong> <a href="tel:+393334444222">+39 333 4444 222</a></span>
        </div>
        <div class="contact-quick-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <span><strong lang="en">Mail:</strong> <a href="mailto:info@cathome.it">info@cathome.it</a></span>
        </div>
        <div class="contact-quick-item">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>Via Francesco Gatti 12, Milano</span>
        </div>
    </div>

</main>

<?php
require __DIR__ . '/../partials/_footer.html';
?>
