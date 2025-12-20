document.addEventListener('DOMContentLoaded', function() {
    // Gestione Dropdown Profilo
    const profileBtn = document.getElementById("profileDropdownBtn");
    const dropdown = document.getElementById("profileDropdown");

    if(profileBtn && dropdown) {
        
        profileBtn.addEventListener('click', function() {
            dropdown.classList.toggle("show");
        });

        profileBtn.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                dropdown.classList.toggle("show");
            }
        });

        window.addEventListener('click', function(event) {
            if (!event.target.matches('.profile-pic')) {
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });
    }
});