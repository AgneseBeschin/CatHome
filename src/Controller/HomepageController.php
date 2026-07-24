<?php

namespace App\Controller;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;

class HomepageController
{
    public function __invoke(): void
    {
        $catListingRepository = new CatListingRepository();
        $photoRepository = new PhotoRepository();
        $adoptedCats = $catListingRepository->getAdoptedCats(4);
        $photos = [];
        foreach ($adoptedCats as $adoptedCat) {
            $photos[$adoptedCat->getId()] = $photoRepository->getPhotosByCat($adoptedCat->getId());
        }

        // Output Finale
        echo View::render('homepage.php', [
            'cats' => $adoptedCats,
            'photos' => $photos,
            'headerActiveItem' => HeaderItem::Home,
        ]);
    }
}