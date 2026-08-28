document.addEventListener("DOMContentLoaded", function() {
    const backToTopBtn = document.getElementById("backToTopBtn");
    
    if (!backToTopBtn) return;

    // il button compare dopo 300 pixel di scroll
    const scrollThreshold = 300; 

    window.addEventListener("scroll", function() {
        if (window.scrollY > scrollThreshold) {
            backToTopBtn.classList.add("is-visible");
            backToTopBtn.removeAttribute("aria-hidden");
            backToTopBtn.removeAttribute("tabindex");
        } else {
            backToTopBtn.classList.remove("is-visible");
            backToTopBtn.setAttribute("aria-hidden", "true");
            backToTopBtn.setAttribute("tabindex", "-1");
        }
    });
});