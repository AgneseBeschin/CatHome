<?php
require_once __DIR__ . '/core/Config.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/models/catmodel.php';

$catModel = new CatModel();

$adoptedCats = $catModel->getAdoptedCats(4);

// Preparazione dati per il template
$adoptedCatsHTML = "";

if (empty($adoptedCats)) {
    // Fallback se non ci sono ancora gatti adottati nel DB
    $adoptedCatsHTML = '<p class="no-results">Ancora nessun micio adottato, sii tu il primo!</p>';
} else {
    foreach ($adoptedCats as $cat) {
        // Logica icone sesso
        $isMale = ($cat['sesso'] === 'M');
        $cardData = [
            'id'             => $cat['id'],
            'nome'           => htmlspecialchars($cat['nome']),
            'eta_formattata' => htmlspecialchars($cat['eta_formattata']),
            'foto_path'      => htmlspecialchars($cat['foto_path']),
            'alt_text'       => htmlspecialchars($cat['alt_text']),
            'sesso_icon'     => $isMale ? '&#9794;' : '&#9792;',
            'sesso_css'      => $isMale ? 'sex-m' : 'sex-f'
        ];
        $adoptedCatsHTML .= View::render('components/cat_card.html', $cardData);
    }
}

// Header con 'active_home' valorizzato
$headerHTML = View::render('layout/header.html', [
    'breadcrumbs'    => '', 
    'active_home'    => 'active', 
    'active_gatti'   => '',
    'active_gattile' => ''
]);

$footerHTML = View::render('layout/footer.html');

// Output Finale
echo View::render('pages/home.html', [
    'header'            => $headerHTML,
    'footer'            => $footerHTML,
    'adopted_cats_list' => $adoptedCatsHTML
]);
?>