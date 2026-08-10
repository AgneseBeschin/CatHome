// gestione filtri di ricerca (pagina "I nostri gatti")

document.addEventListener('DOMContentLoaded', function() {
    let formFiltri = document.querySelector('.filter-container');

    // Costante: nome campo del form (inglese) -> chiave usata in catalogoGatti (italiano)
    const CAMPO_TO_CHIAVE_CATALOGO = {
        breed: 'razza',
        gender: 'sesso',
        size: 'taglia',
        fur: 'pelo',
        age: 'eta'
    };

    // Elementi HTML dei filtri
    let filtri = {
        breed: document.getElementById('breed'),
        gender: document.getElementById('gender'),
        size: document.getElementById('size'),
        fur: document.getElementById('fur'),
        age: document.getElementById('age')
    };
    if (!formFiltri) return;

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
            let url = '/gatti' + (queryString ? '?' + queryString : '');

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function(res) {
                    if (!res.ok) throw new Error('richiesta filtri fallita');
                    return res.json();
                })
                .then(function(cats) {
                    mostraRisultati(cats);
                    history.pushState({ cats: cats }, '', url);
                })
                .catch(function() {
                    // qualcosa è andato storto: ricadiamo su una normale navigazione
                    formFiltri.submit();
                });
        });

        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.cats) {
                mostraRisultati(e.state.cats);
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

    function mostraRisultati(cats) {
        let sezione = document.querySelector('.cats-collection-section');
        if (!sezione) return;

        if (!cats.length) {
            sezione.innerHTML = '<div class="no-results-box" role="alert">' +
                '<h3>Ops! Non c\'è traccia di micetti con questi super-poteri! 🐾</h3>' +
                '<p>Sembra che i nostri attuali ospiti felini non corrispondano ai criteri.</p>' +
                '<p><a href="/gatti" style="color:var(--accent-color)">Resetta i filtri</a> e riprova!</p>' +
            '</div>';
            return;
        }

        sezione.innerHTML = '<div class="cats-collection">' + cats.map(creaCardHtml).join('') + '</div>';
    }
});
