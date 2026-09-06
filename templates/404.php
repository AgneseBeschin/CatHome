<?php

use App\Enum\HeaderItem;

$pageTitle = 'Pagina non trovata';

$headerActiveItem = HeaderItem::Home;

$breadcrumbs = [
    ['href' => u('/'), 'label' => 'Home'],
    ['href' => '',  'label' => 'Pagina non trovata'],
];

require 'partials/_header.php';
?>

<main id="main-content" class="page-container error-page">

    <div class="error-figure">
        <span class="error-code" aria-hidden="true">404</span>
        <img src="<?= u('/media/images/cat-peek.png') ?>" alt="" class="error-cat-peek"/>
    </div>

    <h1 class="error-title">Questa pagina non c'è</h1>

    <p class="error-text">
        L'indirizzo che hai aperto non esiste, oppure la pagina è stata spostata.
        Se l'hai digitato a mano, controlla che sia scritto correttamente.
    </p>

    <nav class="error-links" aria-label="Pagine principali">
        <a href="<?= u('/') ?>" class="error-link">
            <span class="error-link-title">
                <span class="error-link-label" lang="en">Homepage</span>
                <svg class="error-link-arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
            <span class="error-link-text">Riparti dall'inizio</span>
        </a>
        <a href="<?= u('/gatti') ?>" class="error-link">
            <span class="error-link-title">
                <span class="error-link-label">I nostri gatti</span>
                <svg class="error-link-arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
            <span class="error-link-text">Guarda chi cerca casa</span>
        </a>
        <a href="<?= u('/contatti') ?>" class="error-link">
            <span class="error-link-title">
                <span class="error-link-label">Contatti</span>
                <svg class="error-link-arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
            <span class="error-link-text">Segnalaci il link rotto</span>
        </a>
    </nav>

</main>

<?php require 'partials/_footer.html'; ?>
