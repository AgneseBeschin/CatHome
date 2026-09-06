<?php

namespace App\Controller;

use App\Core\View;
use App\Enum\HeaderItem;

class AboutController
{
    public function __invoke(): void
    {
        $breadcrumbs = [
            ['href' => u('/'), 'label' => 'Home'],
            ['href' => '', 'label' => 'Il Gattile'],
        ];

        echo View::render('about.php', [
            'pageTitle'        => 'Chi Siamo',
            'headerActiveItem' => HeaderItem::About,
            'breadcrumbs'      => $breadcrumbs,
        ]);
    }
}
