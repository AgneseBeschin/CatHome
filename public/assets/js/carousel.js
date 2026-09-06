document.addEventListener('DOMContentLoaded', function() {
    
    const container = document.getElementById('carouselContainer');
    const imgElement = document.getElementById('mainCatImage');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const counterElement = document.getElementById('imgCounter');

    if (!container || !imgElement || !prevBtn || !nextBtn) return;

    // Leggiamo i dati JSON passati dall'attributo data-images
    let images = [];
    try {
        images = JSON.parse(container.getAttribute('data-images'));
    } catch (e) {
        console.error("Errore parsing immagini", e);
        return;
    }

    // Se non ci sono immagini o ce n'è una sola, nascondiamo i bottoni
    if (images.length <= 1) {
        document.querySelector('.carousel-controls').style.display = 'none';
        return;
    }

    let currentIndex = 0;

    function updateImage() {
        // Effetto fade-out semplice
        imgElement.style.opacity = '0.8';
        
        setTimeout(() => {
            imgElement.src = images[currentIndex].path;
            imgElement.alt = images[currentIndex].alt_text;
            imgElement.style.opacity = '1';

            if (counterElement)
                counterElement.textContent = (currentIndex + 1) + ' / ' + images.length;

        }, 150);
    }

    // Event Listener Click NEXT
    nextBtn.addEventListener('click', function() {
        currentIndex++;
        if (currentIndex >= images.length) {
            currentIndex = 0; 
        }
        updateImage();
    });

    // Event Listener Click PREV
    prevBtn.addEventListener('click', function() {
        currentIndex--;
        if (currentIndex < 0) {
            currentIndex = images.length - 1; 
        }
        updateImage();
    });

    // Supporto frecce tastiera per accessibilità 
    container.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight') nextBtn.click();
        if (e.key === 'ArrowLeft') prevBtn.click();
    });
});