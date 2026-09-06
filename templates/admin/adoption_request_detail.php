<?php

use App\Enum\AdoptionStatus;
use App\Enum\CatListing\ListingStatus;
use App\Presenter\CatListingPresenter;

$request = $summary->request;
$user    = $summary->user;
$cat     = $summary->cat;

$statusClass = match($request->getStatus()) {
    AdoptionStatus::Pending  => 'badge-pending',
    AdoptionStatus::Accepted => 'badge-positive',
    AdoptionStatus::Rejected => 'badge-rejected',
};

$yesNo = fn(?bool $v) => $v === null ? 'Non indicato' : ($v ? 'Sì' : 'No');
$esc   = fn(?string $s) => htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

    <div class="admin-detail-header">
        <h1>Richiesta #<?= $request->getId() ?></h1>
        <span class="badge <?= $statusClass ?>"><?= $esc($request->getStatus()->value) ?></span>
    </div>

    <div class="admin-detail-sections">

        <!-- Richiedente -->
        <section class="admin-detail-section" aria-labelledby="section-user">
            <h2 id="section-user">Richiedente</h2>
            <div class="admin-detail-grid">
                <div class="admin-detail-field">
                    <label>Nome completo</label>
                    <p><?= $esc($user->getName() . ' ' . $user->getSurname()) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Email</label>
                    <p><?= $esc($user->getEmail()) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Telefono</label>
                    <p><?= $user->getTelephone() ? $esc($user->getTelephone()) : '<em>Non fornito</em>' ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Codice fiscale</label>
                    <p><?= $user->getTaxCode() ? $esc($user->getTaxCode()) : '<em>Non fornito</em>' ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Componenti del nucleo familiare</label>
                    <p><?= $user->getFamilyMembers() !== null ? $user->getFamilyMembers() : '<em>Non indicato</em>' ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Data di nascita</label>
                    <p><?= $user->getBirthDate() ? $esc($user->getBirthDate()->format('d/m/Y')) : '<em>Non fornita</em>' ?></p>
                </div>
            </div>
        </section>

        <!-- Gatto -->
        <section class="admin-detail-section" aria-labelledby="section-cat">
            <h2 id="section-cat">Gatto</h2>
            <div class="admin-detail-grid">
                <div class="admin-detail-field">
                    <label>Nome</label>
                    <p>
                        <a href="<?= u('/dettaglio-gatto') ?>?id=<?= $cat->getId() ?>" class="admin-link">
                            <?= $esc($cat->getName()) ?>
                        </a>
                    </p>
                </div>
                <div class="admin-detail-field">
                    <label>Razza</label>
                    <p><?= $esc($cat->getBreed()->value) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Sesso</label>
                    <p><?= $esc($cat->getGender()->value) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Età</label>
                    <p><?= $esc(CatListingPresenter::calculateAge($cat->getBirthDate())) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Stato annuncio</label>
                    <p>
                        <?php
                        $catStatusClass = match($cat->getStatus()) {
                            ListingStatus::Available   => 'badge-positive',
                            ListingStatus::Unavailable => 'badge-unavailable',
                            ListingStatus::Adopted     => 'badge-pending',
                        };
                        ?>
                        <span class="badge <?= $catStatusClass ?>"><?= $esc($cat->getStatus()->value) ?></span>
                    </p>
                </div>
            </div>
        </section>

        <!-- Motivazioni -->
        <section class="admin-detail-section" aria-labelledby="section-motivazioni">
            <h2 id="section-motivazioni">Motivazioni</h2>
            <div class="admin-detail-grid">
                <div class="admin-detail-field">
                    <label>Allergie</label>
                    <p><?= $yesNo($request->hasAllergy()) ?></p>
                </div>
                <div class="admin-detail-field">
                    <label>Segue un veterinario</label>
                    <p><?= $yesNo($request->getVeterinarian()) ?></p>
                </div>
                <?php if ($request->getDisabilitiesPathologies()): ?>
                <div class="admin-detail-field admin-detail-field--full">
                    <label>Disabilità / Patologie</label>
                    <p><?= $esc($request->getDisabilitiesPathologies()) ?></p>
                </div>
                <?php endif; ?>
                <?php if ($request->getPastPets()): ?>
                <div class="admin-detail-field admin-detail-field--full">
                    <label>Animali avuti in passato</label>
                    <p><?= $esc($request->getPastPets()) ?></p>
                </div>
                <?php endif; ?>
                <?php if ($request->getDesire()): ?>
                <div class="admin-detail-field admin-detail-field--full">
                    <label>Motivazione adozione</label>
                    <p><?= $esc($request->getDesire()) ?></p>
                </div>
                <?php endif; ?>
                <?php if ($request->getMessage()): ?>
                <div class="admin-detail-field admin-detail-field--full">
                    <label>Messaggio aggiuntivo</label>
                    <p><?= $esc($request->getMessage()) ?></p>
                </div>
                <?php endif; ?>
                <div class="admin-detail-field">
                    <label>Ricevuta il</label>
                    <p><?= $esc($request->getCreatedAt()?->format('d/m/Y H:i')) ?></p>
                </div>
            </div>

            <?php if ($request->getStatus() === AdoptionStatus::Pending): ?>
            <div class="admin-detail-actions">
                <form method="POST" action="<?= u('/admin/richiesta') ?>?id=<?= $request->getId() ?>">
                    <button type="submit" name="action" value="approva" class="btn-approve">Approva</button>
                </form>
                <form method="POST" action="<?= u('/admin/richiesta') ?>?id=<?= $request->getId() ?>">
                    <button type="submit" name="action" value="rifiuta" class="btn-reject">Rifiuta</button>
                </form>
            </div>
            <?php endif; ?>
        </section>

    </div>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
