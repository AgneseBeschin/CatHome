<?php

use App\Enum\CatListing\Age;
use App\Enum\CatListing\Breed;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\ListingStatus;
use App\Enum\CatListing\Size;

require __DIR__ . '/../partials/_header.php';

/** stampa le option di un enum marcando quella attiva */
$renderOptions = function (array $cases, string $filterKey) use ($activeFilters): void {
    foreach ($cases as $case) {
        $selected = ($activeFilters[$filterKey] ?? '') === $case->value ? ' selected="selected"' : '';
        echo '<option value="' . htmlspecialchars($case->value, ENT_QUOTES, 'UTF-8') . '"' . $selected . '>'
            . htmlspecialchars($case->value, ENT_QUOTES, 'UTF-8') . '</option>';
    }
};
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header admin-page-header--actions">
            <div>
                <h1>Gestione Gatti</h1>
                <p class="admin-page-subtitle">Tutti gli annunci presenti nel sistema</p>
            </div>
            <a href="<?= u('/admin/gatto') ?>" class="btn-filter-action">Nuovo annuncio</a>
        </div>

        <aside class="filters-toolbar" aria-label="Filtri annunci">
            <form action="<?= u('/admin/gatti') ?>" method="GET" class="filter-container"
                  data-results="#admin-cats-results" data-format="html">

                <div class="filter-group">
                    <label for="status">Stato</label>
                    <select name="status" id="status">
                        <option value="">Tutti</option>
                        <?php $renderOptions(ListingStatus::cases(), 'status'); ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="breed">Razza</label>
                    <select name="breed" id="breed">
                        <option value="">Tutte</option>
                        <?php $renderOptions(Breed::cases(), 'breed'); ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="age">Età</label>
                    <select name="age" id="age">
                        <option value="">Tutte</option>
                        <?php $renderOptions(Age::cases(), 'age'); ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="gender">Sesso</label>
                    <select name="gender" id="gender">
                        <option value="">Tutti</option>
                        <?php $renderOptions(Gender::cases(), 'gender'); ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="fur">Pelo</label>
                    <select name="fur" id="fur">
                        <option value="">Tutti</option>
                        <?php $renderOptions(FurLength::cases(), 'fur'); ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="size">Taglia</label>
                    <select name="size" id="size">
                        <option value="">Tutte</option>
                        <?php $renderOptions(Size::cases(), 'size'); ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter-action">Filtra</button>
                    <a href="<?= u('/admin/gatti') ?>" class="reset-filter-action">Resetta</a>
                </div>
            </form>
        </aside>

        <div id="admin-cats-results" aria-live="polite">
            <?php require __DIR__ . '/_cats_table.php'; ?>
        </div>

    </div>
</main>

<script>
    let filtriAttivi = <?= $activeFiltersJson ?>;
    const catalogoGatti = <?= $catalogoGattiJson ?>;
</script>

<?php require __DIR__ . '/../partials/_footer.html' ?>
