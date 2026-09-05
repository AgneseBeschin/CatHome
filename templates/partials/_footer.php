<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
?>

<footer>
    <div class="footer-content">
        
        <div class="footer-brand">
            <h2>CatHome</h2>
            <p>
                È un ente <span lang="en">No-Profit</span> dedicato a trovare una casa per ogni gatto abbandonato o in difficoltà.
            </p>
            <p>
                Operiamo grazie al lavoro dei volontari e al sostegno delle vostre donazioni. 
                La trasparenza è la nostra promessa.
            </p>
        </div>

        <div class="footer-col">
            <h3>Menu</h3>
            <ul>
                <li>
                    <?php if ($currentPath === '/'): ?>
                        <span class="active" aria-current="page" lang="en">Homepage</span>
                    <?php else: ?>
                        <a href="/" lang="en">Homepage</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($currentPath === '/gatti'): ?>
                        <span class="active" aria-current="page">I nostri gatti</span>
                    <?php else: ?>
                        <a href="/gatti">I nostri gatti</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($currentPath === '/chi-siamo'): ?>
                        <span class="active" aria-current="page">Chi siamo</span>
                    <?php else: ?>
                        <a href="/chi-siamo">Chi siamo</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($currentPath === '/dona'): ?>
                        <span class="active" aria-current="page">Dona ora</span>
                    <?php else: ?>
                        <a href="/dona">Dona ora</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($currentPath === '/dove-trovarci'): ?>
                        <span class="active" aria-current="page">Dove puoi trovarci</span>
                    <?php else: ?>
                        <a href="/dove-trovarci">Dove puoi trovarci</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contatti</h3>
            <ul>
                <li>Tel: <a href="tel:+393334444222">+39 333 4444 222</a></li>
                <li><span lang="en">Mail</span>: <a href="mailto:info@cathome.it">info@cathome.it</a></li>
                <li>
                    <?php if ($currentPath === '/contatti'): ?>
                        <span class="active" aria-current="page">Inviaci un messaggio</span>
                    <?php else: ?>
                        <a href="/contatti">Inviaci un messaggio</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>I Nostri Orari:</h3>
            <ul>
                <li>Da Lunedì a Venerdì:<br />9:00 - 18:00</li>
                <li>Sabato:<br />9:00 - 13:00</li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 CatHome. <span lang="en">All rights reserved.</span></p>

        <div class="footer-social">
            <a href="https://www.facebook.com/profile.php?id=100069744247180" class="social-icon" aria-label="Facebook">
                <span class="icon" aria-hidden="true"><?= \App\Provider\IconProvider::get('facebook') ?></span>
            </a>
            <a href="https://www.instagram.com/cat_home20/" class="social-icon" aria-label="Instagram">
                <span class="icon" aria-hidden="true"><?= \App\Provider\IconProvider::get('instagram') ?></span>
            </a>
            <a href="https://www.tiktok.com/@cathomesg" class="social-icon" aria-label="TikTok">
                <span class="icon" aria-hidden="true"><?= \App\Provider\IconProvider::get('tiktok') ?></span>
            </a>
        </div>
    </div>
</footer>

<script src="/assets/js/main.js"></script>
<script src="/assets/js/menu.js"></script>
<script src="/assets/js/filtri.js"></script>
<script src="/assets/js/carousel.js"></script>

</body>
</html>