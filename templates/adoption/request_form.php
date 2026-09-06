<?php
/** @var \App\Entity\CatListing $cat */
/** @var \App\Entity\AdoptionRequest|null $request */
/** @var string[] $errors */
/** @var bool $locked richiesta già accettata o rifiutata: sola lettura */

use App\Enum\AdoptionStatus;

/* Sola lettura: i campi restano leggibili (è un dato che ha scritto l'utente) ma non
   modificabili, e i pulsanti Salva/Elimina spariscono. La guardia vera è nel controller. */
$locked = !empty($locked);
$ro     = $locked ? ' readonly="readonly"' : '';
$dis    = $locked ? ' disabled="disabled"' : '';

$statusClass = match ($request?->getStatus()) {
    AdoptionStatus::Pending  => 'badge-pending',
    AdoptionStatus::Accepted => 'badge-positive',
    AdoptionStatus::Rejected => 'badge-rejected',
    default                  => '',
};

$breadcrumbs = [
    ['href' => u('/'),      'label' => 'Home'],
    ['href' => u('/gatti'), 'label' => 'I nostri gatti'],
    ['href' => u('/dettaglio-gatto') . '?id=' . $cat->getId(), 'label' => $cat->getName()],
    ['href' => '',       'label' => 'Modulo di adozione'],
];

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container">

    <div class="adoption-wrapper">
        <div class="adoption-card">

            <div class="adoption-header">
                <h1 class="login-title">Modulo di adozione di <?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?></h1>

                <?php if ($request !== null): ?>
                    <div class="adoption-dates">
                        <p>Data: <?= htmlspecialchars($request->getCreatedAt()->format('d/m/Y'), ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Modificato il: <?= htmlspecialchars($request->getUpdatedAt()->format('d/m/Y'), ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Stato: <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($request->getStatus()->value, ENT_QUOTES, 'UTF-8') ?></span></p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($locked): ?>
                <p class="admin-form-notice" role="status">
                    La tua richiesta è stata <?= htmlspecialchars($request->getStatus()->value, ENT_QUOTES, 'UTF-8') ?>:
                    puoi rileggerla ma non modificarla né eliminarla. Per qualsiasi cambiamento
                    <a href="<?= u('/contatti') ?>">contatta il rifugio</a>.
                </p>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="login-error" role="alert">
                    <?php foreach ($errors as $err): ?>
                        <p><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= u('/adotta') ?>?id=<?= $cat->getId() ?>">
                <input type="hidden" name="action" value="save"/>

                <div class="adoption-field">
                    <label for="disabilita_patologie">
                        In famiglia ci sono bambini, anziani, persone con disabilità psico-fisiche o con
                        particolari patologie?<br/>Di che età?
                    </label>
                    <textarea id="disabilita_patologie" name="disabilita_patologie" rows="4" maxlength="500" required="required"<?= $ro ?>><?= htmlspecialchars($request?->getDisabilitiesPathologies() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label>Ci sono o ci sono state in famiglia allergie al pelo di animali?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="allergia" value="no" <?= $request?->hasAllergy() === false ? 'checked="checked"' : '' ?> required="required"<?= $dis ?> /> No</label>
                        <label><input type="radio" name="allergia" value="si" <?= $request?->hasAllergy() === true ? 'checked="checked"' : '' ?> required="required"<?= $dis ?> /> Sì</label>
                    </div>
                </div>

                <div class="adoption-field">
                    <label for="desiderio">Da dove nasce il vostro desiderio di adottare un gatto?</label>
                    <textarea id="desiderio" name="desiderio" rows="4" maxlength="500" required="required"<?= $ro ?>><?= htmlspecialchars($request?->getDesire() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label for="animali_passati">Avete già avuto animali?<br/>Se sì, quali e quanti?</label>
                    <textarea id="animali_passati" name="animali_passati" rows="4" maxlength="500" required="required"<?= $ro ?>><?= htmlspecialchars($request?->getPastPets() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label>Avete un veterinario di fiducia?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="veterinario" value="no" <?= $request?->getVeterinarian() === false ? 'checked="checked"' : '' ?> required="required"<?= $dis ?> /> No</label>
                        <label><input type="radio" name="veterinario" value="si" <?= $request?->getVeterinarian() === true ? 'checked="checked"' : '' ?> required="required"<?= $dis ?> /> Sì</label>
                    </div>
                </div>

                <div class="adoption-field">
                    <label for="messaggio">
                        Avete domande o volete condividere altre informazioni che non sono state richieste nel modulo?
                    </label>
                    <textarea id="messaggio" name="messaggio" rows="4" maxlength="500"<?= $ro ?>><?= htmlspecialchars($request?->getMessage() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <?php if (!$locked): ?>
                <div class="adoption-actions">
                    <?php if ($request !== null): ?>
                        <button type="submit" form="adoption-delete-form" class="btn-reject">Elimina</button>
                    <?php endif; ?>
                    <button type="submit" class="btn-form-save">Salva</button>
                </div>
                <?php endif; ?>
            </form>

            <?php if ($request !== null && !$locked): ?>
                <form id="adoption-delete-form" method="POST" action="<?= u('/adotta') ?>?id=<?= $cat->getId() ?>" class="form-hidden">
                    <input type="hidden" name="action" value="delete"/>
                </form>
            <?php endif; ?>

        </div>
    </div>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
