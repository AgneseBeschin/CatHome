<?php

use App\Enum\HeaderItem;
use App\Provider\IconProvider;
use App\Security\Authenticator;

$isHome = ($headerActiveItem ?? null) === HeaderItem::Home;
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') . ' - CatHome' : 'CatHome - Troviamo la tua metà felina' ?></title>

    <link rel="stylesheet" href="/assets/css/style.css"/>
    <link rel="icon" href="/media/images/logo.png"/>
</head>
<body<?= isset($bodyClass) ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>

<a href="#main-content" class="skip-link">Vai al contenuto principale</a>

<header>
    <div class="header-container">
        <div class="header-item">
            <?php if ($isHome): ?>
                <span class="logo-link" aria-current="page">
                    <img src="/media/images/logo.png" alt="CatHome">
                </span>
            <?php else: ?>
                <a href="/" class="logo-link" aria-label="Torna alla pagina iniziale">
                    <img src="/media/images/logo.png" alt="CatHome">
                </a>
            <?php endif; ?>
        </div>
        <nav class="main-nav header-item center" aria-label="Menu Principale">
            <ul>
                <li>
                    <?php if ($headerActiveItem === HeaderItem::Home): ?>
                        <span class="active" aria-current="page" lang="en">Home</span>
                    <?php else: ?>
                        <a href="/" lang="en">Home</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($headerActiveItem === HeaderItem::OurCats): ?>
                        <span class="active" aria-current="page">I nostri gatti</span>
                    <?php else: ?>
                        <a href="/gatti">I nostri gatti</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($headerActiveItem === HeaderItem::About): ?>
                        <span class="active" aria-current="page">Il Gattile</span>
                    <?php else: ?>
                        <a href="/chi-siamo">Il Gattile</a>
                    <?php endif; ?>
                </li>
                <li>
                    <?php if (($headerActiveItem ?? null) === HeaderItem::Donate): ?>
                        <span class="active" aria-current="page">Dona ora</span>
                    <?php else: ?>
                        <a href="/dona">Dona ora</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>

        <div class="header-actions header-item right">
            <?php if (Authenticator::check()): ?>
            <div class="user-area">
                <button type="button" id="profileDropdownBtn" class="btn-profile" aria-expanded="false"
                        aria-controls="profileDropdown" aria-label="Apri menu utente">
                    <span class="icon" aria-hidden="true"><?= IconProvider::get('user') ?></span>
                </button>

                <div class="dropdown-menu" id="profileDropdown" role="menu" aria-label="Sottomenu Utente">
                    <?php if (Authenticator::isAdmin()): ?>
                    <a href="/admin" role="menuitem">Pannello Admin</a>
                    <?php endif; ?>
                    <a href="/profilo" role="menuitem">Il mio Profilo</a>
                    <a href="/logout" role="menuitem" lang="en">Logout</a>
                </div>
            </div>
            <?php else: ?>
                <a href="/login" class="btn-login">Accedi</a>
            <?php endif; ?>
        </div>
    </div>

    <?php
        $breadcrumbs = $breadcrumbs ?? [];
        $index = 0;
        $breadcrumbLength = count($breadcrumbs);

        if ($breadcrumbLength > 0) :
    ?>
    <nav class="breadcrumbs" aria-label="Percorso di navigazione">
        <div class="breadcrumbs-inner">
            <?php foreach ($breadcrumbs as $breadcrumb) : ?>
                <?php if ($index === $breadcrumbLength - 1 || empty($breadcrumb['href'])): ?>
                    <span aria-current="page"><?= htmlspecialchars($breadcrumb['label'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($breadcrumb['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($breadcrumb['label'], ENT_QUOTES, 'UTF-8') ?></a>
                    <span aria-hidden="true">-</span>
                <?php endif; ?>
                <?php $index++ ?>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>
</header>
