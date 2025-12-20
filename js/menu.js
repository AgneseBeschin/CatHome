// gestione menu profilo

document.addEventListener('DOMContentLoaded', function() {
    var bottoneProfilo = document.getElementById("profileDropdownBtn");
    var menuTendina = document.getElementById("profileDropdown");

    if (bottoneProfilo && menuTendina) {
        
        // gestione click...
        bottoneProfilo.addEventListener('click', function(evento) {
            // blocca il click qui, altrimenti verrebbe chiuso subito
            evento.stopPropagation(); 
            // aggiunge o toglie la classe CSS "show" che lo rende visibile
            menuTendina.classList.toggle("show");
        });

        // per chi usa la tastiera (accessibilità)
        bottoneProfilo.addEventListener('keydown', function(e) {
            // supporta sia Invio che Barra Spaziatrice
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault(); // impedisce lo scroll della pagina con lo spazio
                menuTendina.classList.toggle("show");
            }
        });
    }

    // se l'utente clicca in un punto qualsiasi fuori dal menu, il menu si chiude
    window.addEventListener('click', function(event) {
        if (menuTendina && menuTendina.classList.contains('show')) {
            // verifica se il click è avvenuto fuori dal pulsante profilo
            if (!event.target.matches('.profile-pic')) {
                menuTendina.classList.remove('show');
            }
        }
    });
});