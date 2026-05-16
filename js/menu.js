// Gestione menu profilo

document.addEventListener('DOMContentLoaded', function() {
    var bottoneProfilo = document.getElementById("profileDropdownBtn");
    var menuTendina = document.getElementById("profileDropdown");

    if (bottoneProfilo && menuTendina) {
        
        // 1. Gestione Click
        bottoneProfilo.addEventListener('click', function(evento) {
            evento.stopPropagation();
            
            var isOpen = menuTendina.classList.toggle("show");
            
            bottoneProfilo.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // 2. Chiusura se l'utente clicca fuori dal menu
        window.addEventListener('click', function(event) {
            if (menuTendina.classList.contains('show')) {
                // Verifica sicura: chiudi solo se il click NON è dentro il bottone e NON è dentro il menu
                if (!bottoneProfilo.contains(event.target) && !menuTendina.contains(event.target)) {
                    menuTendina.classList.remove('show');
                    bottoneProfilo.setAttribute('aria-expanded', 'false'); // Resetta lo stato
                }
            }
        });

        // 3. Chiusura con tasto Esc
        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && menuTendina.classList.contains('show')) {
                menuTendina.classList.remove('show');
                bottoneProfilo.setAttribute('aria-expanded', 'false');
                
                // Riporta il focus visibile sul bottone dopo aver chiuso il menu
                bottoneProfilo.focus(); 
            }
        });
    }
});