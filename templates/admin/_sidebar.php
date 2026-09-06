<?php

use App\Enum\AdminNavItem;
use App\Provider\IconProvider;

?>
<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
        <span class="admin-sidebar-eyebrow">Pannello</span>
        <strong lang="en">Admin Panel</strong>
    </div>
    <nav class="admin-sidebar-nav" aria-label="Navigazione amministrazione">
        <a href="<?= u('/admin') ?>" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Dashboard ? ' active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= IconProvider::get('dashboard') ?></span> <span lang="en">Dashboard</span>
        </a>
        <a href="<?= u('/admin/contatti') ?>" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Leads ? ' active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= IconProvider::get('mail') ?></span> <span lang="en">Leads</span>
        </a>
        <a href="<?= u('/admin/gatti') ?>" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Gatti ? ' active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= IconProvider::get('cat') ?></span> Gatti
        </a>
        <a href="<?= u('/admin/richieste') ?>" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::AdoptionRequests ? ' active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= IconProvider::get('heart') ?></span> Richieste Adozione
        </a>
    </nav>
</aside>
