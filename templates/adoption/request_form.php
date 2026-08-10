<?php
/** @var \App\Entity\CatListing $cat */
/** @var \App\Entity\AdoptionRequest|null $request */

$breadcrumbs = [
    ['href' => '/',      'label' => 'Home'],
    ['href' => '/gatti', 'label' => 'I nostri gatti'],
    ['href' => '/dettaglio-gatto?id=' . $cat->getId(), 'label' => $cat->getName()],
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
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" action="/adotta?id=<?= $cat->getId() ?>">
                <input type="hidden" name="action" value="save"/>

                <div class="adoption-field">
                    <label for="disabilita_patologie">
                        In famiglia ci sono bambini, anziani, persone con disabilità psico-fisiche o con
                        particolari patologie?<br/>Di che età?
                    </label>
                    <textarea id="disabilita_patologie" name="disabilita_patologie" rows="4" maxlength="500" required><?= htmlspecialchars($request?->getDisabilitiesPathologies() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label>Ci sono o ci sono state in famiglia allergie al pelo di animali?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="allergia" value="no" <?= $request?->hasAllergy() === false ? 'checked' : '' ?> required /> No</label>
                        <label><input type="radio" name="allergia" value="si" <?= $request?->hasAllergy() === true ? 'checked' : '' ?> required /> Sì</label>
                    </div>
                </div>

                <div class="adoption-field">
                    <label for="desiderio">Da dove nasce il vostro desiderio di adottare un gatto?</label>
                    <textarea id="desiderio" name="desiderio" rows="4" maxlength="500" required><?= htmlspecialchars($request?->getDesire() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label for="animali_passati">Avete già avuto animali?<br/>Se sì, quali e quanti?</label>
                    <textarea id="animali_passati" name="animali_passati" rows="4" maxlength="500" required><?= htmlspecialchars($request?->getPastPets() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-field">
                    <label>Avete un veterinario di fiducia?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="veterinario" value="no" <?= $request?->getVeterinarian() === false ? 'checked' : '' ?> required /> No</label>
                        <label><input type="radio" name="veterinario" value="si" <?= $request?->getVeterinarian() === true ? 'checked' : '' ?> required /> Sì</label>
                    </div>
                </div>

                <div class="adoption-field">
                    <label for="messaggio">
                        Avete domande o volete condividere altre informazioni che non sono state richieste nel modulo?
                    </label>
                    <textarea id="messaggio" name="messaggio" rows="4" maxlength="500"><?= htmlspecialchars($request?->getMessage() ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="adoption-actions">
                    <?php if ($request !== null): ?>
                        <button type="submit" form="adoption-delete-form" class="btn-reject">Elimina</button>
                    <?php endif; ?>
                    <button type="submit" class="btn-form-save">Salva</button>
                </div>
            </form>

            <?php if ($request !== null): ?>
                <form id="adoption-delete-form" method="POST" action="/adotta?id=<?= $cat->getId() ?>" style="display:none;">
                    <input type="hidden" name="action" value="delete"/>
                </form>
            <?php endif; ?>

        </div>
    </div>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
