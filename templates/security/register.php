<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Registrati - CatHome</title>

    <link rel="stylesheet" href="<?= u('/assets/css/style.css') ?>"/>
    <link rel="icon" href="data:;base64,iVBORw0KGgo="/>
</head>
<body class="auth-body">

<main id="main-content" class="page-container auth-page">

    <a href="<?= htmlspecialchars($backUrl ?? u('/'), ENT_QUOTES, 'UTF-8') ?>" class="auth-back-link">&#8592; Torna indietro</a>

    <h1 class="auth-title">CatHome</h1>
    <p class="auth-subtitle">Crea il tuo account</p>

    <div class="auth-wrapper">
        <div class="login-card auth-card">

            <?php if (!empty($errors)): ?>
                <div class="login-error" role="alert">
                    <?php foreach ($errors as $err): ?>
                        <p><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= u('/registrazione') ?>">

                <div class="login-field">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        maxlength="30"
                        value="<?= htmlspecialchars($old['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="username"
                        aria-describedby="username-hint"
                        required="required"
                    />
                    <p id="username-hint" class="helper-text">Il tuo nome utente che userai per accedere (ad esempio: <code>mario_rossi</code>)</p>
                </div>

                <div class="login-field">
                    <label for="nome">Nome</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        maxlength="50"
                        value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="given-name"
                        required="required"
                    />
                </div>

                <div class="login-field">
                    <label for="cognome">Cognome</label>
                    <input
                        type="text"
                        id="cognome"
                        name="cognome"
                        maxlength="50"
                        value="<?= htmlspecialchars($old['cognome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="family-name"
                        required="required"
                    />
                </div>

                <div class="login-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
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
                        minlength="8"
                        autocomplete="new-password"
                        aria-describedby="password-hint"
                        required="required"
                    />
                    <p id="password-hint" class="helper-text">Almeno 8 caratteri fra cui una lettera maiuscola, un numero e un simbolo</p>
                </div>

                <div class="login-field">
                    <label for="conferma_password">Conferma password</label>
                    <input
                        type="password"
                        id="conferma_password"
                        name="conferma_password"
                        minlength="8"
                        autocomplete="new-password"
                        required="required"
                    />
                </div>

                <button type="submit" class="btn-form-save login-submit">Registrati</button>

            </form>

            <hr class="auth-divider"/>

            <p class="auth-footer-text">
                Hai già un account? <a href="<?= u('/login') ?>" class="auth-link">Accedi</a>
            </p>

            <img src="<?= u('/media/images/cat-peek.png') ?>" alt="" class="auth-cat-peek"/>

        </div>
    </div>

</main>

</body>
</html>
