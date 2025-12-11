<?php

require_once 'core/config.php';
require_once 'core/database.php';
require_once 'core/view.php';
require_once 'models/catmodel.php';

// 1. Sessione
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Recupero Dati (Model)
$catModel = new CatModel();
$gatti = $catModel->getGattiDisponibili();

// 3. Elaborazione Logica (Generazione lista HTML)
$htmlLista = "";

// Fallback di prova se il DB è vuoto
if (empty($gatti)) {
    // Nota: simuliamo la struttura dati del DB per il fallback
    $gatti = [
        ['id' => 1, 'nome' => 'Godzilla', 'sesso' => 'M', 'foto_path' => null, 'foto_alt' => null],
        ['id' => 2, 'nome' => 'Lasagna', 'sesso' => 'F', 'foto_path' => null, 'foto_alt' => null],
        ['id' => 3, 'nome' => 'Bing Chilling', 'sesso' => 'F', 'foto_path' => null, 'foto_alt' => null],
        ['id' => 4, 'nome' => 'Maurizio Costanzo', 'sesso' => 'M', 'foto_path' => null, 'foto_alt' => null]
    ];
}


foreach ($gatti as $gatto) {
    // Se il DB ritorna un path, lo usiamo, altrimenti default
    $imgSrc = !empty($gatto['foto_path']) ? $gatto['foto_path'] : 'img/gatti/default.jpg';
    
    // Se c'è un alt text nel DB lo usiamo, altrimenti generiamo uno standard
    $altText = !empty($gatto['foto_alt']) ? htmlspecialchars($gatto['foto_alt']) : 'Foto di ' . htmlspecialchars($gatto['nome']);

    // Preparazione dati per il template cat_card.html
    $datiCard = [
        'id' => $gatto['id'],
        'nome' => htmlspecialchars($gatto['nome']),
        'foto_path' => $imgSrc,
        'alt_text' => $altText,
        'classe_sesso' => ($gatto['sesso'] === 'M') ? 'male' : 'female',
        'icona_sesso' => ($gatto['sesso'] === 'M') ? '&#9794;' : '&#9792;',
        'label_sesso' => ($gatto['sesso'] === 'M') ? 'Maschio' : 'Femmina'
    ];

    $htmlLista .= View::render('components/cat_card.html', $datiCard);
}

// 4. Preparazione Header (Auth Links)
$authLinks = '';
if (isset($_SESSION['user_id'])) {
    $authLinks = '<span>Ciao, ' . htmlspecialchars($_SESSION['user_nome']) . '</span> ' .
                 '<a href="profilo.php">Il mio profilo</a> <span class="separator">/</span> ' .
                 '<a href="logout.php"><span lang="en">Logout</span></a>';
} else {
    $authLinks = '<a href="login.php">Accedi / Registrati</a>';
}

// 5. Render Header
$headerHTML = View::render('layout/header.html', [
    'auth_links' => $authLinks,
    'active_home' => '',
    'active_gatti' => 'active-link',
    'active_dona' => ''
]);

// 6. Render Footer
$footerHTML = View::render('layout/footer.html', []);

// 7. Render Contenuto Pagina
$pageContent = View::render('pages/gatti.html', [
    'lista_gatti' => $htmlLista
]);

// 8. Output Finale
echo View::render('layout/main.html', [
    'page_title' => 'I nostri gatti - CatHome',
    'meta_description' => 'Scopri i gatti disponibili per l\'adozione a Padova.',
    'breadcrumb' => 'I nostri gatti',
    'header_content' => $headerHTML,
    'footer_content' => $footerHTML,
    'page_content' => $pageContent
]);
?>