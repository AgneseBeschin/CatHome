// Gestione menu profilo e menu di navigazione su mobile

document.addEventListener('DOMContentLoaded', function() {

    // Comportamento comune ai due menu a tendina dell'header:
    // click per aprire/chiudere, chiusura cliccando fuori e con Esc.
    function gestisciTendina(bottone, menuTendina) {
        if (!bottone || !menuTendina) {
            return;
        }

        // Niente stopPropagation: il click deve arrivare a window, così aprire
        // un menu chiude l'altro (il controllo qui sotto evita l'auto-chiusura).
        bottone.addEventListener('click', function() {
            var isOpen = menuTendina.classList.toggle("show");

            bottone.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        window.addEventListener('click', function(event) {
            if (menuTendina.classList.contains('show')) {
                if (!bottone.contains(event.target) && !menuTendina.contains(event.target)) {
                    menuTendina.classList.remove('show');
                    bottone.setAttribute('aria-expanded', 'false');
                }
            }
        });

        window.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && menuTendina.classList.contains('show')) {
                menuTendina.classList.remove('show');
                bottone.setAttribute('aria-expanded', 'false');
                bottone.focus();
            }
        });
    }

    gestisciTendina(
        document.getElementById("profileDropdownBtn"),
        document.getElementById("profileDropdown")
    );

    gestisciTendina(
        document.getElementById("navToggleBtn"),
        document.getElementById("mainNavList")
    );
});
