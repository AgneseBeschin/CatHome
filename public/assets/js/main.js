document.addEventListener('DOMContentLoaded', function() {
    
    // gestione dello skip link (per tastiera)
    var skipLink = document.querySelector('.skip-link');
    if (skipLink) {
        skipLink.addEventListener('click', function() {
            var mainContent = document.getElementById('main-content');
            if (mainContent) {
                mainContent.setAttribute('tabindex', '-1');
                mainContent.focus();
            }
        });
    }

    // rimozione dei link circolari: un link che punta alla pagina corrente
    // perde l'href e viene marcato come pagina corrente per gli screen reader
    document.querySelectorAll('header a[href], footer a[href]').forEach(function(link) {
        if (link.hash || link.origin !== window.location.origin) {
            return;
        }
        if (link.pathname !== window.location.pathname || link.search !== window.location.search) {
            return;
        }

        link.removeAttribute('href');
        link.removeAttribute('aria-label');
        link.setAttribute('aria-current', 'page');
    });

    // funzione per messaggi alert personalizzati
    // possiamo aggiugere css bellino
    window.mostraAlert = function(messaggio) {
        alert(messaggio);
    };

    // validazione delle email
    window.validaEmail = function(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    };
});