<?php

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header">
            <h1>Richieste di Contatto</h1>
            <p class="admin-page-subtitle">Tutti i messaggi ricevuti dal modulo contatti — <?= count($leads) ?> totali</p>
        </div>

        <?php
        $columns = ['#', 'Nome', 'Cognome', 'Email', 'Telefono', 'Messaggio', 'Ricevuta il'];
        $rows = [];
        foreach ($leads as $lead) {
            $rows[] = [
                $lead->getId(),
                htmlspecialchars($lead->getName(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($lead->getSurname(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($lead->getEmail(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($lead->getTelephone(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($lead->getMessage(), ENT_QUOTES, 'UTF-8'),
                $lead->getCreatedAt()?->format('d/m/Y'),
            ];
        }
        $ariaLabel = 'Elenco richieste di contatto';
        $emptyMessage = 'Nessuna richiesta di contatto presente.';
        require __DIR__ . '/_list_table.php';
        ?>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
