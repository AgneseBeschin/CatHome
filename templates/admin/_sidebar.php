<?php

use App\Enum\AdminNavItem;
use App\Provider\IconProvider;

?>
<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
        <span class="admin-sidebar-eyebrow">Pannello</span>
        <strong>Admin Panel</strong>
    </div>
    <nav class="admin-sidebar-nav" aria-label="Navigazione amministrazione">
        <a href="/admin" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Dashboard ? ' active' : '' ?>">
            <span class="icon"><?= IconProvider::get('dashboard') ?></span> Dashboard
        </a>
        <a href="/admin/contatti" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Leads ? ' active' : '' ?>">
            <span class="icon"><?= IconProvider::get('mail') ?></span> Leads
        </a>
        <a href="/admin/gatti" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::Gatti ? ' active' : '' ?>">
            <span class="icon"><?= IconProvider::get('cat') ?></span> Gatti
        </a>
        <a href="/admin/richieste" class="admin-sidebar-link<?= $adminActiveItem === AdminNavItem::AdoptionRequests ? ' active' : '' ?>">
            <span class="icon"><?= IconProvider::get('heart') ?></span> Richieste Adozione
        </a>
    </nav>
</aside>
