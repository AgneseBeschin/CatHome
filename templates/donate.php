<?php

use App\Provider\IconProvider;

require 'partials/_header.php';

$impatto = [
    ['importo' => '5 €',  'cosa' => 'Cibo per un gatto per una settimana'],
    ['importo' => '15 €', 'cosa' => 'Un trattamento antiparassitario'],
    ['importo' => '30 €', 'cosa' => 'Un richiamo vaccinale'],
    ['importo' => '80 €', 'cosa' => 'Una sterilizzazione completa'],
];
?>

<main id="main-content" class="page-container donate-wrapper">

    <div class="donate-hero">
        <div class="donate-hero-icon">
            <span class="icon" aria-hidden="true"><?= IconProvider::get('heart') ?></span>
        </div>
        <h1>Dona ora</h1>
        <p>
            Non riceviamo fondi pubblici. Il cibo, i vaccini e le visite veterinarie
            dei gatti del gattile arrivano solo da chi decide di donare.
        </p>
    </div>

    <section class="donate-section" aria-labelledby="heading-impatto">
        <h2 id="heading-impatto" class="donate-section-title">Cosa copre la tua donazione</h2>

        <ul class="impact-ladder">
            <?php foreach ($impatto as $voce): ?>
                <li class="impact-card">
                    <span class="impact-amount"><?= $voce['importo'] ?></span>
                    <span class="impact-label"><?= $voce['cosa'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="donate-section" aria-labelledby="heading-come-donare">
        <h2 id="heading-come-donare" class="donate-section-title">Come donare</h2>

        <div class="donate-methods">

            <div class="donate-method" aria-labelledby="heading-paypal">
                <h3 id="heading-paypal" class="donate-method-title">Con <span lang="en">PayPal</span> o carta</h3>
                <p class="donate-method-text">
                    Donazione immediata, con o senza account. Ti portiamo sulla pagina
                    sicura di <span lang="en">PayPal</span>, dove scegli tu l'importo.
                </p>

                <form action="https://www.paypal.com/donate" method="post" target="_blank" rel="noopener noreferrer">
                    <input type="hidden" name="hosted_button_id" value="6SMZLC2ZN344S"/>
                    <button type="submit" class="btn-hero">
                        Dona con <span lang="en">PayPal</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                    <p class="donate-method-note">Si apre in una nuova scheda sul sito di <span lang="en">PayPal</span>.</p>
                </form>
            </div>

            <div class="donate-method" aria-labelledby="heading-bonifico">
                <h3 id="heading-bonifico" class="donate-method-title">Con bonifico bancario</h3>
                <p class="donate-method-text">
                    Nessuna commissione per il gattile. Copia le coordinate nella tua
                    banca: l'IBAN si seleziona tutto con un clic.
                </p>

                <dl class="bank-details">
                    <dt>Beneficiario</dt>
                    <dd>CatHome Ente <span lang="en">No-Profit</span></dd>

                    <dt>IBAN</dt>
                    <dd><span class="iban">IT02L0123456789012345678901</span></dd>

                    <dt>Causale</dt>
                    <dd>Donazione a favore del gattile</dd>
                </dl>
            </div>

        </div>
    </section>

    <aside class="donate-transparency" aria-labelledby="heading-trasparenza">
        <h2 id="heading-trasparenza">Dove vanno i fondi</h2>
        <p>
            CatHome è un ente no-profit: ogni anno pubblichiamo il rendiconto delle
            donazioni ricevute e di come sono state spese. Se vuoi vedere i conti o
            donare in modo diverso, <a href="<?= u('/contatti') ?>">scrivici</a>.
        </p>
    </aside>

</main>

<?php require 'partials/_footer.html'; ?>
