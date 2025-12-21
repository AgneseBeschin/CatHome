<?php
require_once __DIR__ . '/core/Config.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/models/catmodel.php';

$catModel = new CatModel();

// Recupero Filtri 
$filters = [
    'razza'  => isset($_GET['razza']) ? trim($_GET['razza']) : null,
    'sesso'  => isset($_GET['sesso']) ? trim($_GET['sesso']) : null,
    'eta'    => isset($_GET['eta'])   ? trim($_GET['eta'])   : null,
    'pelo'   => isset($_GET['pelo'])  ? trim($_GET['pelo'])  : null,
    'taglia' => isset($_GET['taglia'])? trim($_GET['taglia']): null,
];
$filters = array_filter($filters, function($value) { return !empty($value); });

$cats = $catModel->getAvailableCats($filters);

$catListHTML = "";
$noResultsMessageHTML = "";

if (empty($cats)) {
    // Messaggio Nessun Risultato 
    $noResultsMessageHTML = '
        <div class="no-results-box" role="alert">
            <h3>Ops! Non c\'è traccia di micetti con questi super-poteri! 🐾</h3>
            <p>Sembra che i nostri attuali ospiti felini non corrispondano ai criteri.</p>
            <p><a href="gatti.php" style="color:var(--accent-color)">Resetta i filtri</a> e riprova!</p>
        </div>';
} else {
    foreach ($cats as $cat) {
        $cardTemplatePath = 'components/cat_card.html';

        $isMale = ($cat['sesso'] === 'M');
        $sessoIcon = $isMale ? '&#9794;' : '&#9792;';   // Simboli maschio/femmina
        $sessoCss  = $isMale ? 'sex-m' : 'sex-f';

        $cardData = [
            'id'             => $cat['id'],
            'nome'           => htmlspecialchars($cat['nome']),
            'eta_formattata' => htmlspecialchars($cat['eta_formattata']),
            'foto_path'      => htmlspecialchars($cat['foto_path']),
            'alt_text'       => htmlspecialchars($cat['alt_text']),
            'sesso_icon'     => $sessoIcon,
            'sesso_css'      => $sessoCss
        ];
        
        $catListHTML .= View::render($cardTemplatePath, $cardData);
    }
}

$breadcrumbsHTML = '<a href="index.php" lang="en">Home</a> <span aria-hidden="true">/</span> <strong>I nostri gatti</strong>';
$headerHTML = View::render('layout/header.html', [
    'breadcrumbs'    => $breadcrumbsHTML,
    
    // --- GESTIONE MENU ATTIVO ---
    'active_home'    => '',        
    'active_gatti'   => 'active',  
    'active_gattile' => ''         
]);
$footerHTML = View::render('layout/footer.html');

// --- LOGICA FILTRI DINAMICI ---
// recuperiamo l'elenco di tutti i gatti disponibili con le loro proprietà
// ci servirà per eliminare le opzioni non disponibili quando selezioniamo dei filtri di ricerca
$queryCatalogo = "SELECT razza, sesso, taglia, pelo, data_nascita FROM annuncio_gatto WHERE status = 'disponibile'";
$resCatalogo = Database::getInstance()->getConnection()->query($queryCatalogo);

$catalogoGatti = [];
while ($row = $resCatalogo->fetch_assoc()) {
    // trasformiamo la data di nascita in categoria età ("cucciolo", "adulto", "senior")
    $row['eta'] = $catModel->getAgeCategory($row['data_nascita']); 
    unset($row['data_nascita']);
    $catalogoGatti[] = $row;
}

// passiamo l'intero catalogo al JS come JSON
$jsonCatalogo = json_encode($catalogoGatti);

echo View::render('pages/gatti.html', [
    'header'             => $headerHTML,
    'footer'             => $footerHTML,
    'cat_list'           => $catListHTML,
    'no_results_message' => $noResultsMessageHTML,
    'catalogo_js'        => $jsonCatalogo,
    'filtri_attivi'      => json_encode($filters)
]);
?>