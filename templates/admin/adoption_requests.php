<?php

use App\Enum\AdoptionStatus;

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header">
            <h1>Richieste di Adozione</h1>
            <p class="admin-page-subtitle">Tutte le richieste pervenute — <?= count($summaries) ?> totali</p>
        </div>

        <?php
        $columns = ['#', 'Gatto', 'Richiedente', 'Email', 'Stato', 'Ricevuta il', 'Azioni'];
        $rows = [];
        foreach ($summaries as $summary) {
            $statusClass = match ($summary->request->getStatus()) {
                AdoptionStatus::Pending  => 'badge-pending',
                AdoptionStatus::Accepted => 'badge-positive',
                AdoptionStatus::Rejected => 'badge-rejected',
            };

            $rows[] = [
                $summary->request->getId(),
                '<a href="' . u('/dettaglio-gatto') . '?id=' . $summary->cat->getId() . '" class="admin-link">'
                    . htmlspecialchars($summary->cat->getName(), ENT_QUOTES, 'UTF-8') . '</a>',
                htmlspecialchars($summary->user->getName() . ' ' . $summary->user->getSurname(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($summary->user->getEmail(), ENT_QUOTES, 'UTF-8'),
                '<span class="badge ' . $statusClass . '">' . htmlspecialchars($summary->request->getStatus()->value, ENT_QUOTES, 'UTF-8') . '</span>',
                $summary->request->getCreatedAt()?->format('d/m/Y'),
                '<a href="' . u('/admin/richiesta') . '?id=' . $summary->request->getId() . '" class="admin-link">Dettagli</a>',
            ];
        }
        $ariaLabel = 'Elenco richieste di adozione';
        $emptyMessage = 'Nessuna richiesta di adozione presente.';
        require __DIR__ . '/_list_table.php';
        ?>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
