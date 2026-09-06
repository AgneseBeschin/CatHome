<?php

use App\Provider\IconProvider;

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header">
            <h1>Ciao, <span lang="en">Admin</span> 👋</h1>
            <p class="admin-page-subtitle">Pronti a trovare casa a qualche micio? Ecco cosa c'è da fare oggi.</p>
        </div>

        <div class="dashboard-cards">
            <div class="stat-card stat-card--cats">
                <span class="stat-card-icon"><?= IconProvider::get('cat') ?></span>
                <p class="stat-card-label">Gatti in cerca di casa</p>
                <p class="stat-card-value"><?= $availableCatsCount ?></p>
                <a href="<?= u('/admin/gatti') ?>?status=disponibile" class="stat-card-cta">Vedi lista &#8594;</a>
            </div>

            <div class="stat-card stat-card--requests">
                <span class="stat-card-icon"><?= IconProvider::get('mail') ?></span>
                <p class="stat-card-label">Richieste di contatto</p>
                <p class="stat-card-value"><?= $leadsCount ?></p>
                <a href="<?= u('/admin/contatti') ?>" class="stat-card-cta">Vedi lista &#8594;</a>
            </div>
        </div>

        <div class="stat-card stat-card--users">
            <span class="stat-card-icon"><?= IconProvider::get('users') ?></span>
            <div>
                <p class="stat-card-label">Utenti registrati</p>
                <p class="stat-card-value"><?= $usersCount ?></p>
            </div>
        </div>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
