    <?php

    use App\Presenter\CatListingPresenter;

    $firstPhoto = null;
    if (isset($photos) && isset($photos[$cat->getId()])) {
        $firstPhoto = $photos[$cat->getId()][0] ?? null;
    }
    ?>
    <a href="<?= u('/dettaglio-gatto') ?>?id=<?= $cat->getId() ?>" class="cat-card" aria-label="Vedi dettagli di <?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($cat->getBreed()->value, ENT_QUOTES, 'UTF-8') ?>">
        <div class="card-image">
            <img src="<?= htmlspecialchars(u($firstPhoto?->getPath() ?? '/media/images/default-cat.jpg'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($firstPhoto?->getAltText() ?? '', ENT_QUOTES, 'UTF-8') ?>" loading="lazy" />

            <span class="sex-icon <?= CatListingPresenter::getGenderClass($cat->getGender()) ?>">
                <?= CatListingPresenter::getGenderIcon($cat->getGender()) ?>
            </span>
        </div>

        <div class="card-content">
            <h3 class="cat-name"><?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="cat-age"><?= CatListingPresenter::calculateAge($cat->getBirthDate()) ?></p>
        </div>
    </a>