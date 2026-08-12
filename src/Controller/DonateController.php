<?php

namespace App\Controller;

use App\Core\View;
use App\Enum\HeaderItem;

class DonateController
{
    public function __invoke(): void
    {
        $breadcrumbs = [
            ['href' => '/', 'label' => 'Home'],
            ['href' => '', 'label' => 'Dona ora'],
        ];

        echo View::render('donate.php', [
            'pageTitle'        => 'Dona ora',
            'headerActiveItem' => HeaderItem::Donate ?? HeaderItem::Home,
            'breadcrumbs'      => $breadcrumbs,
        ]);
    }
}