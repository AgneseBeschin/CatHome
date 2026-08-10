<?php

use App\Security\Authenticator;

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container">

    <div class="login-wrapper">
        <div class="login-card">

            <h1 class="login-title">Il mio Profilo</h1>

            <div class="profile-info">
                <p>
                    <strong>Nome:</strong>
                    <?= htmlspecialchars($_SESSION['user_name'] . ' ' . $_SESSION['user_surname'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p>
                    <strong>Ruolo:</strong>
                    <?= htmlspecialchars(ucfirst(Authenticator::role()), ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

            <a href="/logout" class="btn-filter-action login-submit" lang="en">Logout</a>

        </div>
    </div>

</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
