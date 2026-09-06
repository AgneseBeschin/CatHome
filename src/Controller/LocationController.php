<?php

namespace App\Controller;

use App\Core\View;
use App\Enum\HeaderItem;

class LocationController
{
    public function __invoke(): void
    {
        $breadcrumbs = [
            ['href' => u('/'), 'label' => 'Home'],
            ['href' => '', 'label' => 'Dove puoi trovarci'],
        ];

        echo View::render('location.php', [
            'pageTitle'        => 'Dove puoi trovarci',
            'headerActiveItem' => HeaderItem::About,
            'breadcrumbs'      => $breadcrumbs,
        ]);
    }
}