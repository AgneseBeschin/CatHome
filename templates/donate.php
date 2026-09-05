<?php require 'partials/_header.php'; ?>

<main id="main-content" class="page-container">

    <h1>Dona ora per i nostri gatti</h1>
    <p>Il tuo contributo, anche piccolo, ci aiuta a garantire cibo, stallo e cure veterinarie a tutti gli ospiti del gattile.</p>

    <section aria-labelledby="heading-paypal">
        <h2 id="heading-paypal">Sostienici con PayPal o Carta</h2>
        <p>Puoi fare una donazione rapida e sicura direttamente tramite la piattaforma di PayPal o con qualsiasi carta di credito/debito.</p>

        <form action="https://www.paypal.com/donate" method="post" target="_blank" rel="noopener noreferrer" style="margin-top: 20px;">
            <input type="hidden" name="hosted_button_id" value="6SMZLC2ZN344S" />
            <button type="submit" class="btn-hero" aria-label="Dona con PayPal o Carta di credito in una nuova scheda">
                Dona con <span lang="en">PayPal</span>
            </button>
        </form>
    </section>

    <section aria-labelledby="heading-bonifico">
        <h2 id="heading-bonifico">Donazione tramite Bonifico Bancario</h2>
        <p>Se preferisci donare tramite bonifico, puoi utilizzare le seguenti coordinate:</p>
        <p><strong>Beneficiario:</strong> CatHome Ente No-Profit</p>
        <p><strong>IBAN:</strong> IT02L0123456789012345678901</p>
        <p><strong>Causale:</strong> Donazione a favore del Gattile</p>
    </section>

</main>

<?php require 'partials/_footer.html'; ?>