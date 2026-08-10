<?php

namespace App\Controller;

use App\Core\View;
use App\Enum\HeaderItem;

class LocationController
{
    public function __invoke(): void
    {
        $breadcrumbs = [
            ['href' => '/', 'label' => 'Home'],
            ['href' => '', 'label' => 'Dove puoi trovarci'],
        ];

        echo View::render('location.php', [
            'headerActiveItem' => HeaderItem::About,
            'breadcrumbs'      => $breadcrumbs,
        ]);
    }
}