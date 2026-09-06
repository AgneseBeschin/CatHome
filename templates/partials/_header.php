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

    <link rel="stylesheet" href="<?= u('/assets/css/style.css') ?>"/>
    <link rel="icon" href="<?= u('/media/images/logo.png') ?>"/>
</head>
<body<?= isset($bodyClass) ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>

<a href="#main-content" class="skip-link">Vai al contenuto principale</a>

<header>
    <div class="header-container">
        <div class="header-item">
            <a href="<?= u('/') ?>" aria-label="Torna alla Home" class="logo-link">
                <img src="<?= u('/media/images/logo.png') ?>" alt="CatHome" />
            </a>
        </div>
        <nav class="main-nav dropdown header-item center" aria-label="Menu Principale">
            <button type="button" id="navToggleBtn" class="btn-nav-toggle" aria-expanded="false"
                    aria-controls="mainNavList" aria-label="Apri menu di navigazione">
                <span class="icon" aria-hidden="true"><?= IconProvider::get('menu') ?></span>
            </button>
            <ul id="mainNavList" class="dropdown-menu">
                <li>
                    <a href="<?= u('/') ?>" class="<?= $headerActiveItem == HeaderItem::Home ? 'active' : '' ?>" lang="en">Home</a>
                </li>
                <li>
                    <a href="<?= u('/gatti') ?>" class="<?= $headerActiveItem == HeaderItem::OurCats ? 'active' : '' ?>">I nostri gatti</a>
                </li>
                <li>
                    <a href="<?= u('/chi-siamo') ?>" class="<?= $headerActiveItem == HeaderItem::About ? 'active' : '' ?>">Il Gattile</a>
                </li>
                <li>
                    <a href="<?= u('/dona') ?>" class="<?= (isset($headerActiveItem) && defined('App\Enum\HeaderItem::Donate') && $headerActiveItem == HeaderItem::Donate) ? 'active' : '' ?>">Dona ora</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions header-item right">
            <?php if (Authenticator::check()): ?>
            <div class="dropdown">
                <button type="button" id="profileDropdownBtn" class="btn-profile" aria-expanded="false"
                        aria-controls="profileDropdown" aria-label="Apri menu utente">
                    <span class="icon" aria-hidden="true"><?= IconProvider::get('user') ?></span>
                </button>

                <div class="dropdown-menu" id="profileDropdown" role="menu" aria-label="Sottomenu Utente">
                    <?php if (Authenticator::isAdmin()): ?>
                    <a href="<?= u('/admin') ?>" role="menuitem">Pannello Admin</a>
                    <?php endif; ?>
                    <a href="<?= u('/profilo') ?>" role="menuitem">Il mio Profilo</a>
                    <a href="<?= u('/logout') ?>" role="menuitem" lang="en">Logout</a>
                </div>
            </div>
            <?php else: ?>
                <?php 
                    $isAuthActive = ($headerActiveItem ?? null) === HeaderItem::Login;
                    $isExactLogin = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === u('/login');
                ?>
                <?php if ($isAuthActive && $isExactLogin): ?>
                    <span class="btn-login active" aria-current="page">Accedi</span>
                <?php else: ?>
                    <a href="<?= u('/login') ?>" class="btn-login <?= $isAuthActive ? 'active' : '' ?>">Accedi</a>
                <?php endif; ?>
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
