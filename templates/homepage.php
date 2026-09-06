<?php

use App\Provider\IconProvider;

require 'partials/_header.php'
?>

<main id="main-content" class="page-container">

    <section class="hero-section" aria-label="Benvenuti su CatHome">

        <div class="hero-content">

            <div class="hero-brand-header">
                <span class="icon" aria-hidden="true"><?= IconProvider::get('logo') ?></span>
                <span class="hero-brand-name">CatHome</span>
            </div>

            <h1 class="hero-title">
                Il posto migliore è <span class="text-accent">con te</span>.<br />
                Troviamo <span class="text-accent">la tua metà felina</span>.
            </h1>

            <p class="hero-subtitle">
                Vi diamo il benvenuto nel nostro accogliente rifugio. Qui offriamo
                amore e cure ai gatti in attesa della loro casa per sempre.
            </p>

            <a href="<?= u('/gatti') ?>" class="btn-hero">
                <span class="icon" aria-hidden="true"><?= IconProvider::get('cat') ?></span>
                Vedi i nostri gatti
            </a>
        </div>

        <div class="hero-image-container">
            <img src="<?= u('/media/images/hero-cat.jpg') ?>" alt="Primo piano di un gatto che guarda in camera" class="hero-img"/>
        </div>

    </section>

    <section class="adopted-section" aria-labelledby="adopted-title">
        <div class="adopted-header">
            <h2 id="adopted-title" class="section-title">Alcuni gatti che<br />hanno trovato casa:</h2>
            <p class="section-subtitle">Solamente grazie a voi!</p>
        </div>

        <div class="cats-collection">
            <?php foreach ($cats as $cat):
                require 'partials/components/_cat_card.php';
            endforeach; ?>
        </div>
    </section>

</main>

<?php
require 'partials/_footer.html'
?>