<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\HeaderItem;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;
use App\Security\Authenticator;

class CatsController
{
    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: /');
            exit;
        }

        $catListingRepository = new CatListingRepository();
        $photoRepository      = new PhotoRepository();

        $cats   = $catListingRepository->getAllCats();
        $photos = [];
        foreach ($cats as $cat) {
            $photos[$cat->getId()] = $photoRepository->getPhotosByCat($cat->getId());
        }

        echo View::render('admin/cats.php', [
            'pageTitle'        => 'Gestione Gatti',
            'cats'             => $cats,
            'photos'           => $photos,
            'headerActiveItem' => HeaderItem::Admin,
            'adminActiveItem'  => AdminNavItem::Gatti,
        ]);
    }
}
