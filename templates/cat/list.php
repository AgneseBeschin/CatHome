<?php

use App\Enum\CatListing\Age;
use App\Enum\CatListing\Breed;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\Size;

require __DIR__ . '/../partials/_header.php'
?>

    <main id="main-content" class="page-container">

        <div class="catalog-header">
            <h1>Adotta un gatto</h1>
            <p class="catalog-description">
                Vi presentiamo alcuni dei nostri gattini in cerca di famiglia:
                ognuno con la sua personalità!
            </p>
        </div>

        <aside class="filters-toolbar" aria-label="Filtri di ricerca">
            <form action="" method="GET" class="filter-container" data-results=".cats-collection-section">

                <div class="filter-group">
                    <label for="breed">Razza</label>
                    <select name="breed" id="breed">
                        <option value="">Tutte</option>
                        <?php foreach (Breed::cases() as $breed): ?>
                            <option value="<?= $breed->value ?>"><?= $breed->value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="age">Età</label>
                    <select name="age" id="age">
                        <option value="">Tutte</option>
                        <?php foreach (Age::cases() as $age): ?>
                            <option value="<?= $age->value ?>"><?= $age->value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="gender">Sesso</label>
                    <select name="gender" id="gender">
                        <option value="">Tutti</option>
                        <?php foreach (Gender::cases() as $gender): ?>
                            <option value="<?= $gender->value ?>"><?= $gender->value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="fur">Pelo</label>
                    <select name="fur" id="fur">
                        <option value="">Tutti</option>
                        <?php foreach (FurLength::cases() as $furLength): ?>
                            <option value="<?= $furLength->value ?>"><?= $furLength->value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="size">Taglia</label>
                    <select name="size" id="size">
                        <option value="">Tutte</option>
                        <?php foreach (Size::cases() as $size): ?>
                            <option value="<?= $size->value ?>"><?= $size->value ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter-action">Cerca</button>
                    <a href="<?= u('/gatti') ?>" class="reset-filter-action">Resetta</a>
                </div>
            </form>
        </aside>

        <section class="cats-collection-section" aria-label="Lista gatti disponibili" aria-live="polite">
            <?php if (empty($cats)): ?>
                <?php require __DIR__ . '/../partials/components/_no_available_cats.html'; ?>
            <?php else: ?>
                <div class="cats-collection">
                    <?php foreach ($cats as $cat) {
                        require __DIR__ . '/../partials/components/_cat_card.php';
                    }
                    ?>
                </div>

                <a href="#main-content" id="backToTopBtn" class="btn-hero" aria-label="Torna all'inizio della pagina" aria-hidden="true" tabindex="-1">
                    Torna su
                </a>

            <?php endif; ?>
        </section>

    </main>

    <script>
        let filtriAttivi = <?= $activeFiltersJson ?>;
        const catalogoGatti = <?= $catalogoGattiJson ?>;
    </script>

    <script src="<?= u('/assets/js/backToTop.js') ?>"></script>

<?php
require __DIR__ . '/../partials/_footer.html'
?>