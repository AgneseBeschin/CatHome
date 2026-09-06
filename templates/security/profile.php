<?php

/** @var \App\Entity\User $user */
/** @var bool $saved */
/** @var \App\DTO\AdoptionRequestSummary[] $requests */

use App\Enum\AdoptionStatus;

$esc = fn(?string $s): string => htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');

$orDash = fn(?string $s): string => ($s ?? '') === '' ? '—' : $esc($s);

$initials = mb_strtoupper(mb_substr($user->getName(), 0, 1) . mb_substr($user->getSurname(), 0, 1));

$fields = [
    'Nome'              => $orDash($user->getName()),
    'Cognome'           => $orDash($user->getSurname()),
    'Username'          => $orDash($user->getUsername()),
    'Email'             => $orDash($user->getEmail()),
    'Data di nascita'   => $orDash($user->getBirthDate()?->format('d/m/Y')),
    'Telefono'          => $orDash($user->getTelephone()),
    'Codice fiscale'    => $orDash($user->getTaxCode()),
    'Nucleo familiare'  => $orDash($user->getFamilyMembers() === null ? null : $user->getFamilyMembers() . ' person' . ($user->getFamilyMembers() === 1 ? 'a' : 'e')),
];

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container">

    <div class="profile-wrapper">
        <div class="profile-card">

            <?php if (!empty($saved)): ?>
                <p class="admin-form-notice" role="status">Profilo aggiornato.</p>
            <?php endif; ?>

            <div class="profile-identity">
                <p class="profile-avatar" aria-hidden="true"><?= $esc($initials) ?></p>
                <div class="profile-identity-text">
                    <h1><?= $esc($user->getName() . ' ' . $user->getSurname()) ?></h1>
                    <p class="profile-username">@<?= $esc($user->getUsername()) ?></p>
                    <p>
                        <span class="badge <?= $user->getRole() === 'admin' ? 'badge-positive' : 'badge-unavailable' ?>">
                            <?= $esc($user->getRole() === 'admin' ? 'Amministratore' : 'Utente') ?>
                        </span>
                    </p>
                </div>
            </div>

            <h2 class="profile-section-title">I miei dati</h2>

            <dl class="profile-data">
                <?php foreach ($fields as $label => $value): ?>
                    <div class="profile-data-row">
                        <dt><?= $esc($label) ?></dt>
                        <dd><?= $value ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>

            <p class="profile-hint">
                Username, email e ruolo non sono modificabili: per cambiarli scrivi al
                <a href="<?= u('/contatti') ?>">gattile</a>.
            </p>

            <h2 class="profile-section-title">Le mie richieste di adozione</h2>

            <?php
            $columns = ['Gatto', 'Stato', 'Inviata il', 'Azioni'];
            $rows = [];
            foreach ($requests as $summary) {
                $statusClass = match ($summary->request->getStatus()) {
                    AdoptionStatus::Pending  => 'badge-pending',
                    AdoptionStatus::Accepted => 'badge-positive',
                    AdoptionStatus::Rejected => 'badge-rejected',
                };
                $azione = $summary->request->getStatus() === AdoptionStatus::Pending ? 'Apri' : 'Vedi';

                $rows[] = [
                    '<a href="' . u('/dettaglio-gatto') . '?id=' . $summary->cat->getId() . '" class="admin-link">'
                        . $esc($summary->cat->getName()) . '</a>',
                    '<span class="badge ' . $statusClass . '">' . $esc($summary->request->getStatus()->value) . '</span>',
                    $esc($summary->request->getCreatedAt()?->format('d/m/Y')),
                    '<a href="' . u('/adotta') . '?id=' . $summary->cat->getId() . '" class="admin-link">' . $azione . '</a>',
                ];
            }
            $ariaLabel = 'Elenco delle mie richieste di adozione';
            $emptyMessage = 'Non hai ancora inviato nessuna richiesta di adozione.';
            require __DIR__ . '/../admin/_list_table.php';
            ?>

            <div class="profile-actions">
                <a href="<?= u('/logout') ?>" class="reset-filter-action" lang="en">Logout</a>
                <a href="<?= u('/profilo/modifica') ?>" class="btn-form-save">Modifica profilo</a>
            </div>

        </div>
    </div>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
