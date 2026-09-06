<?php

use App\Provider\IconProvider;

require 'partials/_header.php'
?>

<main id="main-content" class="page-container">

    <section class="hero-section" aria-label="Chi è CatHome">

        <div class="hero-content">

            <div class="hero-brand-header">
                <span class="icon" aria-hidden="true"><?= IconProvider::get('logo') ?></span>
                <span class="hero-brand-name">CatHome</span>
            </div>

            <h1 class="hero-title">
                Da 12 anni, una casa <span class="text-accent">per ogni gatto</span>.
            </h1>

            <p class="hero-subtitle">
                CatHome nasce nel 2014 a Milano dall'idea di un piccolo gruppo di
                volontari: dare una seconda possibilità ai gatti abbandonati o
                trovati per strada. Oggi siamo un gattile no-profit che si occupa
                di accoglienza, cure veterinarie e adozioni responsabili, con un
                solo obiettivo: trovare a ogni gatto la famiglia giusta.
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

    <section class="adopted-section" aria-labelledby="stats-title">
        <div class="adopted-header">
            <h2 id="stats-title" class="section-title">I nostri numeri</h2>
            <p class="section-subtitle">Quello che siamo riusciti a fare, insieme a voi</p>
        </div>

        <div class="stats-grid">
            <div class="about-stat-card">
                <span class="stat-number">500+</span>
                <span class="stat-label">Gatti adottati</span>
            </div>
            <div class="about-stat-card">
                <span class="stat-number">12</span>
                <span class="stat-label">Anni di attività</span>
            </div>
            <div class="about-stat-card">
                <span class="stat-number">30</span>
                <span class="stat-label">Volontari attivi</span>
            </div>
            <div class="about-stat-card">
                <span class="stat-number">98%</span>
                <span class="stat-label">Adozioni riuscite</span>
            </div>
        </div>
    </section>

    <section class="adopted-section" aria-labelledby="values-title">
        <div class="adopted-header">
            <h2 id="values-title" class="section-title">Come lavoriamo</h2>
            <p class="section-subtitle">I principi che guidano ogni adozione</p>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <h3 class="value-title">Cura veterinaria</h3>
                <p class="value-text">Ogni gatto viene visitato, vaccinato e sterilizzato prima dell'adozione.</p>
            </div>
            <div class="value-card">
                <h3 class="value-title">Adozione responsabile</h3>
                <p class="value-text">Un colloquio con la famiglia e un supporto continuo dopo l'adozione.</p>
            </div>
            <div class="value-card">
                <h3 class="value-title">Trasparenza</h3>
                <p class="value-text">Storia clinica e comportamentale completa per ogni gatto del gattile.</p>
            </div>
            <div class="value-card">
                <h3 class="value-title">Comunità</h3>
                <p class="value-text">Una rete di volontari e famiglie affidatarie che si prendono cura di chi aspetta.</p>
            </div>
        </div>
    </section>

</main>

<?php
require 'partials/_footer.html'
?>
