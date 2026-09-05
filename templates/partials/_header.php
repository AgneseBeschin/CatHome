<?php

use App\Enum\HeaderItem;
use App\Provider\IconProvider;
use App\Security\Authenticator;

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
            <a href="/" aria-label="Torna alla Home" class="logo-link">
                <img src="/media/images/logo.png" alt="CatHome">
            </a>
        </div>
        <nav class="main-nav header-item center" aria-label="Menu Principale">
            <ul>
                <li>
                    <a href="/" class="<?= $headerActiveItem == HeaderItem::Home ? 'active' : '' ?>" lang="en">Home</a>
                </li>
                <li>
                    <a href="/gatti" class="<?= $headerActiveItem == HeaderItem::OurCats ? 'active' : '' ?>">I nostri gatti</a>
                </li>
                <li>
                    <a href="/chi-siamo" class="<?= $headerActiveItem == HeaderItem::About ? 'active' : '' ?>">Il Gattile</a>
                </li>
                <li>
                    <a href="/dona" class="<?= (isset($headerActiveItem) && defined('App\Enum\HeaderItem::Donate') && $headerActiveItem == HeaderItem::Donate) ? 'active' : '' ?>">Dona ora</a>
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
    <div class="breadcrumbs">
        <div class="breadcrumbs-inner">
            <?php foreach ($breadcrumbs as $breadcrumb) : ?>
                <a href="<?= htmlspecialchars($breadcrumb['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($breadcrumb['label'], ENT_QUOTES, 'UTF-8') ?></a>
                <?= $index < $breadcrumbLength - 1 ? "<span>-</span>" : "" ?>
                <?php $index++ ?>
                <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</header>
