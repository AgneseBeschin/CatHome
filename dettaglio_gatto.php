<?php
require_once __DIR__ . '/core/Config.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/models/catmodel.php';

if (!isset($_GET['id']) || empty($_GET['id'])) { header("Location: gatti.php"); exit; }
$id_gatto = intval($_GET['id']);
$catModel = new CatModel();
$cat = $catModel->getCatById($id_gatto);
if (!$cat) { header("Location: gatti.php"); exit; }

// --- LOGICA DATI TESTUALI ---
$sterilizzato = $cat['sterilizzazione'] ? 'Sì' : 'No';
$microchip = $cat['microchip'] ? 'Sì' : 'No';
$sessoEsteso = ($cat['sesso'] === 'M') ? 'Maschio' : 'Femmina';
$statusLabel = ($cat['status'] === 'disponibile') ? 'Sì' : 'No';

// --- LOGICA CLASSI CSS PER INDICATORI ---
$sterilizzatoCss = $cat['sterilizzazione'] ? 'check-yes' : 'check-no';
$microchipCss = $cat['microchip'] ? 'check-yes' : 'check-no';
$adottabileCss = ($cat['status'] === 'disponibile') ? 'check-yes' : 'check-no';


$galleryJson = json_encode($cat['images']);
$totalImages = count($cat['images']); 


$allCats = $catModel->getAvailableCats();
shuffle($allCats);
$relatedCatsHTML = "";
$count = 0;
foreach ($allCats as $relCat) {
    if ($count >= 4) break;
    if ($relCat['id'] == $cat['id']) continue;
    $isMale = ($relCat['sesso'] === 'M');
    $cardData = [
        'id' => $relCat['id'], 'nome' => htmlspecialchars($relCat['nome']),
        'eta_formattata' => htmlspecialchars($relCat['eta_formattata']),
        'foto_path' => htmlspecialchars($relCat['foto_path']),
        'alt_text' => htmlspecialchars($relCat['alt_text']),
        'sesso_icon' => $isMale ? '&#9794;' : '&#9792;', 'sesso_css' => $isMale ? 'sex-m' : 'sex-f'
    ];
    $relatedCatsHTML .= View::render('components/cat_card.html', $cardData);
    $count++;
}

// Rendering
$breadcrumbsHTML = '<a href="index.php" lang="en">Home</a> <span aria-hidden="true">/</span> <a href="gatti.php">I nostri gatti</a> <span aria-hidden="true">/</span> <strong>' . htmlspecialchars($cat['nome']) . '</strong>';

$headerHTML = View::render('layout/header.html', [
    'breadcrumbs' => $breadcrumbsHTML, 'active_home' => '', 'active_gatti' => 'active', 'active_gattile' => ''
]);

echo View::render('pages/dettaglio_gatto.html', [
    'header' => $headerHTML,
    'footer' => View::render('layout/footer.html'),
    'id' => $cat['id'],
    'nome' => htmlspecialchars($cat['nome']),
    'descrizione' => nl2br(htmlspecialchars($cat['descrizione'])),
    'foto_path' => htmlspecialchars($cat['main_photo']),
    'alt_text' => htmlspecialchars($cat['main_alt']),
    'razza' => htmlspecialchars($cat['razza']),
    'taglia' => htmlspecialchars($cat['taglia']),
    'eta_formattata' => htmlspecialchars($cat['eta_formattata']),
    'sesso_esteso' => $sessoEsteso,
    'pelo' => htmlspecialchars($cat['pelo']),
    'manto' => htmlspecialchars($cat['manto']),
    'occhi' => htmlspecialchars($cat['occhi']),
    'sterilizzato' => $sterilizzato,
    'microchip' => $microchip,
    'status_label' => $statusLabel,
    'sterilizzato_css' => $sterilizzatoCss,
    'microchip_css' => $microchipCss,
    'adottabile_css' => $adottabileCss,
    
    'related_cats_list' => $relatedCatsHTML,
    'gallery_data' => htmlspecialchars($galleryJson, ENT_QUOTES, 'UTF-8'),
    'total_images' => $totalImages
]);
?>