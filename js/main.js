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