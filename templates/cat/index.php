<?php

use App\Presenter\CatListingPresenter;

$breadcrumbs = [
    ['href' => '/',      'label' => 'Home'],
    ['href' => '/gatti', 'label' => 'I nostri gatti'],
    ['href' => '',       'label' => $cat->getName()],
];

require __DIR__ . '/../partials/_header.php';

$firstPhoto  = $photos[0] ?? null;
$totalImages = count($photos);
$isNeutered   = $cat->isNeutered();
$hasMicrochip = $cat->isHasMicrochip();
?>

<main id="main-content" class="page-container">

    <div class="detail-layout">

        <div class="detail-main-content">

            <div class="gallery-wrapper" id="carouselContainer"
                 data-images="<?= $galleryJson ?>"
                 aria-roledescription="carousel"
                 aria-label="Galleria foto di <?= htmlspecialchars($cat->getName()) ?>">
                <div class="image-frame">
                    <img id="mainCatImage"
                         src="<?= htmlspecialchars($firstPhoto?->getPath() ?? '/media/images/default-cat.jpg') ?>"
                         alt="<?= htmlspecialchars($firstPhoto?->getAltText() ?? '') ?>"
                         class="detail-img"/>
                </div>

                <div class="gallery-controls-bar">
                    <span class="gallery-counter" id="imgCounter" aria-live="polite">1 / <?= $totalImages ?></span>
                    <div class="gallery-arrows">
                        <button type="button" id="prevBtn" class="nav-arrow" aria-label="Immagine precedente">
                            <span aria-hidden="true">&lt;</span>
                        </button>
                        <button type="button" id="nextBtn" class="nav-arrow" aria-label="Immagine successiva">
                            <span aria-hidden="true">&gt;</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="cat-narrative">
                <h2 class="cat-intro-title">Il nostro <?= htmlspecialchars($cat->getName()) ?></h2>
                <div class="cat-description">
                    <p><?= nl2br(htmlspecialchars($cat->getDescription())) ?></p>
                </div>
            </div>

            <div class="cat-specs-section">
                <h3 class="specs-title">Tutte le sue adorate caratteristiche:</h3>

                <div class="specs-list">
                    <div class="spec-item">
                        <span class="spec-key">Razza:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getBreed()->value) ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Taglia:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getSize()?->value ?? '—') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Età:</span>
                        <span class="spec-val"><?= CatListingPresenter::calculateAge($cat->getBirthDate()) ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Sesso:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getGender()->value) ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Pelo:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getFurLength()?->value ?? '—') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Manto:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getCoatColor()?->value ?? '—') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Occhi:</span>
                        <span class="spec-val"><?= htmlspecialchars($cat->getEyeColor()?->value ?? '—') ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Sterilizzato:</span>
                        <span class="spec-val"><?= $isNeutered ? 'Sì' : 'No' ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Microchip:</span>
                        <span class="spec-val"><?= $hasMicrochip ? 'Sì' : 'No' ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-key">Adottabile:</span>
                        <span class="spec-val"><?= $isAvailable ? 'Sì' : 'No' ?></span>
                    </div>
                </div>
            </div>

        </div>

        <aside class="detail-sidebar" aria-label="Riepilogo e Azioni">

            <div class="sidebar-header">
                <h1 class="cat-name-title"><?= htmlspecialchars($cat->getName()) ?></h1>
            </div>

            <div class="summary-data">
                <div class="summary-item">
                    <span class="sum-label">Razza:</span>
                    <span class="sum-val"><?= htmlspecialchars($cat->getBreed()->value) ?></span>
                </div>
                <div class="summary-item">
                    <span class="sum-label">Età:</span>
                    <span class="sum-val"><?= CatListingPresenter::calculateAge($cat->getBirthDate()) ?></span>
                </div>
                <div class="summary-item">
                    <span class="sum-label">Taglia:</span>
                    <span class="sum-val"><?= htmlspecialchars($cat->getSize()?->value ?? '—') ?></span>
                </div>
                <div class="summary-item">
                    <span class="sum-label">Sesso:</span>
                    <span class="sum-val"><?= htmlspecialchars($cat->getGender()->value) ?></span>
                </div>

                <div class="summary-item status-row">
                    <span class="sum-label">Sterilizzato:</span>
                    <span class="status-icon <?= $isNeutered ? 'indicator-positive' : 'indicator-negative' ?>"
                          aria-label="<?= $isNeutered ? 'Sì' : 'No' ?>"
                          title="<?= $isNeutered ? 'Sì' : 'No' ?>"></span>
                </div>
                <div class="summary-item status-row">
                    <span class="sum-label">Microchip:</span>
                    <span class="status-icon <?= $hasMicrochip ? 'indicator-positive' : 'indicator-negative' ?>"
                          aria-label="<?= $hasMicrochip ? 'Sì' : 'No' ?>"
                          title="<?= $hasMicrochip ? 'Sì' : 'No' ?>"></span>
                </div>
                <div class="summary-item status-row">
                    <span class="sum-label">Adottabile:</span>
                    <span class="status-icon <?= $isAvailable ? 'indicator-positive' : 'indicator-negative' ?>"
                          aria-label="<?= $isAvailable ? 'Sì' : 'No' ?>"
                          title="<?= $isAvailable ? 'Sì' : 'No' ?>"></span>
                </div>
            </div>

            <div class="detail-actions-sidebar">
                <?php if ($isAvailable): ?>
                <a href="/adotta?id=<?= $cat->getId() ?>" class="btn-adopt">Adotta ora</a>
                <a href="/contatti?subject=Info+<?= urlencode($cat->getName()) ?>" class="btn-info">Richiedi più informazioni</a>
                <?php else: ?>
                    <p>Questo micio ha già trovato una casa!</p>
                <?php endif; ?>
            </div>

        </aside>

    </div>

    <section class="related-section">
        <h2 class="related-title">Scopri altri mici che cercano casa:</h2>
        <div class="cats-collection">
            <?php
            $photos = $relatedPhotos;
            foreach ($relatedCats as $cat) {
                require __DIR__ . '/../partials/components/_cat_card.php';
            }
            ?>
        </div>
    </section>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
