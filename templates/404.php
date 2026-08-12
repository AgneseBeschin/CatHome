<?php 
$pageTitle = 'Pagina non trovata';

$breadcrumbs = [
    ['href' => '/', 'label' => 'Home'],
    ['href' => '',  'label' => 'Pagina non trovata'],
];

require 'partials/_header.php'; 
?>

<main id="main-content" class="page-container">

    <h1 class="hero-title">Errore 404, Pagina non trovata</h1>
    <h2>
        Ci dispiace, la pagina che stai cercando <span class="text-accent">non esiste</span>, è stata <span class="text-accent">rimossa</span> o l'<span class="text-accent">indirizzo inserito non è corretto</span>.
    </h2>

    <p>Se hai digitato l'indirizzo manualmente, assicurati di averlo scritto correttamente.</p>
    <p>Se hai seguito un link, <a href="/contatti">contattaci</a> per segnalare il problema.</p>

    <a href="/" class="btn-hero" aria-label="Torna alla pagina principale">
        Torna alla <span lang="en">Homepage</span>
    </a>

</main>

<?php require 'partials/_footer.html'; ?>