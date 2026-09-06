<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Accedi - CatHome</title>

    <link rel="stylesheet" href="<?= u('/assets/css/style.css') ?>"/>
    <link rel="icon" href="data:;base64,iVBORw0KGgo="/>
</head>
<body class="auth-body">

<main id="main-content" class="page-container auth-page">

    <a href="<?= htmlspecialchars($backUrl ?? u('/'), ENT_QUOTES, 'UTF-8') ?>" class="auth-back-link">&#8592; Torna indietro</a>

    <h1 class="auth-title">CatHome</h1>
    <p class="auth-subtitle">Siamo felici di rivederti</p>

    <div class="auth-wrapper">
        <div class="login-card auth-card">

            <?php if (isset($success) && $success !== null): ?>
                <div class="login-success" role="status">
                    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error) && $error !== null): ?>
                <div class="login-error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= u('/login') ?>">

                <div class="login-field">
                    <label for="email">Username o Email</label>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        maxlength="100"
                        autocomplete="email"
                        required="required"
                    />
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required="required"
                    />
                </div>

                <button type="submit" class="btn-form-save login-submit">Entra</button>

            </form>

            <hr class="auth-divider"/>

            <p class="auth-footer-text">
                Prima volta su CatHome? <a href="<?= u('/registrazione') ?>" class="auth-link">Crea un account</a>
            </p>

            <img src="<?= u('/media/images/cat-peek.png') ?>" alt="" class="auth-cat-peek"/>

        </div>
    </div>

</main>

</body>
</html>
