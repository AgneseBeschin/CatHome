<?php

require 'partials/_header.php';

$orari = [
    ['giorni' => 'Da lunedì a venerdì', 'orario' => '9:00 - 18:00'],
    ['giorni' => 'Sabato',              'orario' => '9:00 - 13:00'],
    ['giorni' => 'Domenica',            'orario' => 'Chiuso'],
];

$indirizzo = 'Via Francesco Gatti 12, 20162 Milano (MI)';
?>

<main id="main-content" class="page-container">

    <div class="location-hero">
        <div class="location-hero-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <h1>Dove puoi trovarci</h1>
        <p>
            Il gattile è a Milano, in zona Bicoccola. Vieni a conoscere i nostri
            ospiti: non serve appuntamento negli orari di apertura.
        </p>
    </div>

    <section class="location-layout" aria-labelledby="heading-sede">

        <div class="location-map">
            <h2 id="heading-sede" class="visually-hidden">La nostra sede</h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2796.1456975697606!2d9.1911232!3d45.5071456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4786c0ce70743835%3A0x5295a10503b4cd25!2sVia%20Francesco%20Gatti%2C%2012%2C%2020162%20Milano%20MI!5e0!3m2!1sit!2sit!4v1786197535497!5m2!1sit!2sit"
                title="Mappa interattiva della posizione del gattile in Via Francesco Gatti 12, Milano"
                width="100%"
                height="100%"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>

        <div class="location-card">

            <h3 class="location-card-title">Indirizzo e contatti</h3>

            <ul class="location-contacts">
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span><?= $indirizzo ?></span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span><a href="tel:+393334444222">+39 333 4444 222</a></span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <span><a href="mailto:info@cathome.it">info@cathome.it</a></span>
                </li>
            </ul>

            <a class="location-map-link"
               href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode($indirizzo) ?>"
               target="_blank"
               rel="noopener noreferrer">
                Apri le indicazioni stradali
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg>
                <span class="visually-hidden">(si apre in una nuova scheda)</span>
            </a>

            <h3 class="location-card-title location-card-title--spaced">Orari di apertura</h3>

            <ul class="opening-hours">
                <?php foreach ($orari as $riga): ?>
                    <li>
                        <span><?= $riga['giorni'] ?></span>
                        <span class="hours-time"><?= $riga['orario'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

        </div>

    </section>

    <section class="location-section" aria-labelledby="heading-raggiungerci">
        <h2 id="heading-raggiungerci" class="section-title">Come raggiungerci</h2>

        <div class="travel-grid">

            <div class="travel-card">
                <h3 class="travel-title">In metropolitana e autobus</h3>
                <p class="travel-text">
                    Linea M5 (Lilla), fermata <strong>Erba Gatta</strong>: 5 minuti a piedi.
                    In alternativa bus <strong>42</strong> o <strong>67</strong>, fermata
                    <strong>Parco dei Mici</strong>, davanti all'ingresso.
                </p>
            </div>

            <div class="travel-card">
                <h3 class="travel-title">In auto dal centro</h3>
                <p class="travel-text">
                    Percorri Viale Gomitoli verso nord e svolta in Via Francesco Gatti
                    seguendo le indicazioni per la zona Bicoccola/Miauarda.
                </p>
            </div>

            <div class="travel-card">
                <h3 class="travel-title">In auto dall'autostrada</h3>
                <p class="travel-text">
                    Da A4 Torino-Venezia o A52 Tangenziale Nord, esci a
                    <strong>Cormiao</strong> o <strong>Sesto San Felino</strong> e prosegui
                    verso Milano centro/Bicoccola.
                </p>
            </div>

            <div class="travel-card">
                <h3 class="travel-title">Parcheggio</h3>
                <p class="travel-text">
                    Davanti all'ingresso principale trovi un ampio parcheggio gratuito
                    riservato ai visitatori, con posti per disabili.
                </p>
            </div>

        </div>
    </section>

</main>

<?php require 'partials/_footer.html'; ?>
