<?php
/**
 * Tabella dei gatti: usata sia dalla pagina completa sia dalla risposta AJAX dei filtri.
 *
 * @var App\Entity\CatListing[] $cats
 * @var array $photos           id gatto => Photo[]
 * @var array $activeFilters    filtri attualmente applicati
 */

use App\Enum\CatListing\ListingStatus;
use App\Presenter\CatListingPresenter;

$columns = ['Foto', 'Nome', 'Razza', 'Sesso', 'Età', 'Stato', 'Inserito il', 'Azioni'];
$rows = [];
foreach ($cats as $cat) {
    $firstPhoto = $photos[$cat->getId()][0] ?? null;
    $statusClass = match ($cat->getStatus()) {
        ListingStatus::Available   => 'badge-positive',
        ListingStatus::Unavailable => 'badge-pending',
        ListingStatus::Adopted     => 'badge-unavailable',
    };

    $rows[] = [
        '<img'
            . ' src="' . htmlspecialchars(u($firstPhoto?->getPath() ?? '/media/images/default-cat.jpg'), ENT_QUOTES, 'UTF-8') . '"'
            . ' alt="' . htmlspecialchars($firstPhoto?->getAltText() ?? $cat->getName(), ENT_QUOTES, 'UTF-8') . '"'
            . ' class="admin-thumb" loading="lazy" />',
        htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($cat->getBreed()->value, ENT_QUOTES, 'UTF-8'),
        CatListingPresenter::getGenderIcon($cat->getGender()),
        CatListingPresenter::calculateAge($cat->getBirthDate()),
        '<span class="badge ' . $statusClass . '">' . htmlspecialchars($cat->getStatus()->value, ENT_QUOTES, 'UTF-8') . '</span>',
        $cat->getCreatedAt()?->format('d/m/Y'),
        '<a href="' . u('/dettaglio-gatto') . '?id=' . $cat->getId() . '" class="admin-link">Vedi</a>'
            . ' <a href="' . u('/admin/gatto') . '?id=' . $cat->getId() . '" class="admin-link">Modifica</a>',
    ];
}

$ariaLabel = 'Elenco gatti';
$emptyMessage = empty($activeFilters)
    ? 'Nessun gatto presente nel database.'
    : 'Nessun gatto trovato per questi filtri.';
?>

<p class="admin-results-count"><?= count($cats) ?> <?= count($cats) === 1 ? 'gatto trovato' : 'gatti trovati' ?></p>

<?php require __DIR__ . '/_list_table.php'; ?>
