<?php

use App\Enum\CatListing\ListingStatus;
use App\Presenter\CatListingPresenter;

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header">
            <h1>Gestione Gatti</h1>
            <p class="admin-page-subtitle">Tutti gli annunci presenti nel sistema — <?= count($cats) ?> gatti</p>
        </div>

        <?php
        $columns = ['Foto', 'Nome', 'Razza', 'Sesso', 'Età', 'Stato', 'Inserito il', 'Azione'];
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
                    . ' src="' . htmlspecialchars($firstPhoto?->getPath() ?? '/media/images/default-cat.jpg', ENT_QUOTES, 'UTF-8') . '"'
                    . ' alt="' . htmlspecialchars($firstPhoto?->getAltText() ?? $cat->getName(), ENT_QUOTES, 'UTF-8') . '"'
                    . ' class="admin-thumb" loading="lazy" />',
                htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($cat->getBreed()->value, ENT_QUOTES, 'UTF-8'),
                CatListingPresenter::getGenderIcon($cat->getGender()),
                CatListingPresenter::calculateAge($cat->getBirthDate()),
                '<span class="badge ' . $statusClass . '">' . htmlspecialchars($cat->getStatus()->value, ENT_QUOTES, 'UTF-8') . '</span>',
                $cat->getCreatedAt()?->format('d/m/Y'),
                '<a href="/dettaglio-gatto?id=' . $cat->getId() . '" class="admin-link">Vedi</a>',
            ];
        }
        $ariaLabel = 'Elenco gatti';
        $emptyMessage = 'Nessun gatto presente nel database.';
        require __DIR__ . '/_list_table.php';
        ?>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
