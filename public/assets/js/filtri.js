// gestione filtri di ricerca (pagine "I nostri gatti" e "Gestione Gatti" dell'admin)

document.addEventListener('DOMContentLoaded', function() {
    let formFiltri = document.querySelector('.filter-container');

    // lo script è caricato su tutte le pagine: senza data-results la barra filtri
    // non è gestita via AJAX e deve fare il submit normale
    if (!formFiltri || !formFiltri.dataset.results) return;

    let sezioneRisultati = document.querySelector(formFiltri.dataset.results);
    if (!sezioneRisultati) return;

    // "html": il server rinvia il frammento già renderizzato; altrimenti JSON da comporre qui
    let modalitaHtml = formFiltri.dataset.format === 'html';

    // Costante: nome campo del form (inglese) -> chiave usata in catalogoGatti (italiano)
    const CAMPO_TO_CHIAVE_CATALOGO = {
        breed: 'razza',
        gender: 'sesso',
        size: 'taglia',
        fur: 'pelo',
        age: 'eta',
        status: 'status'
    };

    // Elementi HTML dei filtri (status esiste solo lato admin)
    let filtri = {
        breed: document.getElementById('breed'),
        gender: document.getElementById('gender'),
        size: document.getElementById('size'),
        fur: document.getElementById('fur'),
        age: document.getElementById('age'),
        status: document.getElementById('status')
    };

    // imposto il valore delle select in base al valore dei filtri attivi
    if (typeof filtriAttivi !== 'undefined' && filtriAttivi) {
        for (let campo in filtri) {
            if (filtri[campo] && filtriAttivi[campo]) {
                filtri[campo].value = filtriAttivi[campo];
            }
        }
        // applica il colore grigio alle opzioni non disponibili
        aggiornaFiltri();
    }

    // aggiungiamo l'evento a tutti i select
    for (let campo in filtri) {
        if (filtri[campo]) {
            filtri[campo].addEventListener('change', aggiornaFiltri);
        }
    }

    // invio del form: AJAX se il browser lo supporta, altrimenti submit normale
    if (window.fetch && window.history && window.history.pushState) {
        formFiltri.addEventListener('submit', function(e) {
            e.preventDefault();

            let params = new URLSearchParams(new FormData(formFiltri));
            Array.from(params.keys()).forEach(function(chiave) {
                if (!params.get(chiave)) params.delete(chiave);
            });
            let queryString = params.toString();
            let url = location.pathname + (queryString ? '?' + queryString : '');

            fetch(url, {
                headers: modalitaHtml
                    ? { 'X-Requested-With': 'XMLHttpRequest' }
                    : { 'Accept': 'application/json' }
            })
                .then(function(res) {
                    if (!res.ok) throw new Error('richiesta filtri fallita');
                    return modalitaHtml ? res.text() : res.json();
                })
                .then(function(risultati) {
                    mostraRisultati(risultati);
                    history.pushState({ risultati: risultati }, '', url);
                })
                .catch(function() {
                    // qualcosa è andato storto: ricadiamo su una normale navigazione
                    formFiltri.submit();
                });
        });

        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.risultati) {
                mostraRisultati(e.state.risultati);
            } else {
                window.location.reload();
            }
        });
    }

    // un'opzione va tenuta abilitata se esiste almeno un gatto nel catalogo che ha
    // `valore` per `chiaveCatalogo`, rispettando gli altri filtri già selezionati
    function opzioniDisponibili(valore, chiaveCatalogo, valoriSelezionati) {
        return catalogoGatti.some(function(gatto) {
            for (let chiave in valoriSelezionati) {
                if (chiave === chiaveCatalogo) continue; // non confrontiamo il filtro con se stesso
                let filtroAttivo = valoriSelezionati[chiave] !== "";
                if (filtroAttivo && gatto[chiave] !== valoriSelezionati[chiave]) return false;
            }
            return gatto[chiaveCatalogo] === valore;
        });
    }

    // disabilita/nasconde, in ogni select, le opzioni che non darebbero risultati
    // date le scelte fatte negli altri select
    function aggiornaFiltri() {
        if (typeof catalogoGatti === 'undefined') return;

        // valore attuale di ogni select, con la chiave usata in catalogoGatti (italiana)
        let valoriSelezionati = {};
        for (let campo in filtri) {
            if (filtri[campo]) {
                valoriSelezionati[CAMPO_TO_CHIAVE_CATALOGO[campo]] = filtri[campo].value;
            }
        }

        for (let campo in filtri) {
            let select = filtri[campo];
            if (!select) continue;

            let chiaveCatalogo = CAMPO_TO_CHIAVE_CATALOGO[campo];

            for (let i = 0; i < select.options.length; i++) {
                let opzione = select.options[i];
                if (opzione.value === "") continue; // "Tutti/Tutte" è sempre valida

                let giaSelezionata = opzione.value === select.value;
                let filtroDisponibile = opzioniDisponibili(opzione.value, chiaveCatalogo, valoriSelezionati);

                // l'opzione già selezionata resta sempre visibile e abilitata,
                // anche se con le scelte attuali non avrebbe più match
                opzione.disabled = !giaSelezionata && !filtroDisponibile;
                opzione.hidden = !giaSelezionata && !filtroDisponibile;
            }
        }
    }

    function escapeHtml(valore) {
        let div = document.createElement('div');
        div.textContent = valore == null ? '' : valore;
        return div.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function creaCardHtml(gatto) {
        let classeGenere = gatto.gender === 'maschio' ? 'gender-male' : 'gender-female';
        let iconaGenere = gatto.gender === 'maschio' ? '&#9794;' : '&#9792;';
        return '<a href="' + escapeHtml(gatto.url) + '" class="cat-card" aria-label="Vedi dettagli di ' +
            escapeHtml(gatto.name) + ', ' + escapeHtml(gatto.breed) + '">' +
                '<div class="card-image">' +
                    '<img src="' + escapeHtml(gatto.photo) + '" alt="' + escapeHtml(gatto.photo_alt) + '" loading="lazy" />' +
                    '<span class="sex-icon ' + classeGenere + '">' + iconaGenere + '</span>' +
                '</div>' +
                '<div class="card-content">' +
                    '<h3 class="cat-name">' + escapeHtml(gatto.name) + '</h3>' +
                    '<p class="cat-age">' + escapeHtml(gatto.age) + '</p>' +
                '</div>' +
            '</a>';
    }

    function mostraRisultati(risultati) {
        // frammento generato dal nostro stesso endpoint, con le celle già passate
        // per htmlspecialchars lato PHP: qui va inserito così com'è
        if (modalitaHtml) {
            sezioneRisultati.innerHTML = risultati;
            return;
        }

        if (!risultati.length) {
            sezioneRisultati.innerHTML = '<div class="no-results-box" role="alert">' +
                '<h3>Ops! Non c\'è traccia di micetti con questi super-poteri! 🐾</h3>' +
                '<p>Sembra che i nostri attuali ospiti felini non corrispondano ai criteri.</p>' +
                // location.pathname e non "/gatti": il sito deve funzionare anche installato
                // in una sottocartella, dove la lista dei gatti sta in /cathome/gatti
                '<p><a href="' + location.pathname + '" style="color:var(--accent-color)">Resetta i filtri</a> e riprova!</p>' +
            '</div>';
            return;
        }

        sezioneRisultati.innerHTML = '<div class="cats-collection">' + risultati.map(creaCardHtml).join('') + '</div>';
    }
});
