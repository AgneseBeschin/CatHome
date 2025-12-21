// gestione filtri di ricerca (pagina "I nostri gatti")

document.addEventListener('DOMContentLoaded', function() {
    var formFiltri = document.querySelector('.filter-form-row');

    // ogni volta che l'utente cambia un filtro, si controlla quali gatti nel catalogo "sopravvivono" 
    // e si disabilitano le opzioni impossibili nel menu dei filtri
    var filtri = {
        razza: document.getElementById('razza'),
        sesso: document.getElementById('sesso'),
        taglia: document.getElementById('taglia'),
        pelo: document.getElementById('pelo'),
        eta: document.getElementById('eta')
    };

    var linkReset = document.querySelector('.reset-filter-inline');

    if (!formFiltri || typeof catalogoGatti === 'undefined') return;

    // funzione che aggiorna la disponibilità dei filtri
    function aggiornaFiltri() {
        // capiamo cosa ha selezionato l'utente attualmente
        var selezioni = {};
        for (var chiave in filtri) 
            if (filtri[chiave]) 
                selezioni[chiave] = filtri[chiave].value;

        // per ogni menu a tendina, decidiamo quali opzioni abilitare
        for (var target in filtri) {
            if (!filtri[target]) continue;
            var selectCorrente = filtri[target];
            var opzioni = selectCorrente.options;

            for (var i = 0; i < opzioni.length; i++) {
                var valoreOpzione = opzioni[i].value;
                if (valoreOpzione === "") continue;

                // verifichiamo se esiste almeno un gatto nel catalogo che ha 
                // questo valore e rispetta tutte le altre selezioni attive
                var esisteMatch = catalogoGatti.some(function(gatto) {
                    for (var chiave in selezioni) {
                        if (chiave === target) continue; 
                        
                        // se il filtro è attivo e il gatto non corrisponde, viene scartato
                        if (selezioni[chiave] !== "" && gatto[chiave] !== selezioni[chiave])
                            return false;
                    }
                    // se arriviamo qui, controlliamo se il gatto ha la caratteristica dell'opzione
                    return gatto[target] === valoreOpzione;
                });

                if (valoreOpzione === selectCorrente.value) {
                    // se è l'opzione selezionata, deve essere abilitata e visibile
                    opzioni[i].disabled = false;
                    opzioni[i].hidden = false; 
                    opzioni[i].style.display = ""; 
                } else {
                    // se non è selezionata, la disabilitiamo se non ha match
                    opzioni[i].disabled = !esisteMatch;
                    // e la nascondiamo, per pulizia visiva
                    opzioni[i].hidden = !esisteMatch; 
                    opzioni[i].style.color = esisteMatch ? "" : "#ccc";
                }
            }
        }
    }

    // ripristino valori dopo il caricamento
    if (typeof filtriAttivi !== 'undefined' && filtriAttivi) {
        for (var chiave in filtri) {
            if (filtriAttivi[chiave]) {
                filtri[chiave].value = filtriAttivi[chiave];
            }
        }
        // applica il colore grigio alle opzioni non disponibili
        aggiornaFiltri();
    }

    // aggiungiamo l'evento a tutti i select
    for (var chiave in filtri) {
        if (filtri[chiave]) {
            filtri[chiave].addEventListener('change', aggiornaFiltri);
        }
    }

    // gestione button Reset per deselezionare tutti i filtri
    if (linkReset) {
        linkReset.addEventListener('click', function(e) {
            e.preventDefault();
            formFiltri.reset();
            // riabilita tutto graficamente
            for (var chiave in filtri) {
                var ops = filtri[chiave].options;
                for (var i=0; i<ops.length; i++) {
                    ops[i].disabled = false;
                    ops[i].style.color = "";
                }
            }
            window.location.href = 'gatti.php';
        });
    }
});