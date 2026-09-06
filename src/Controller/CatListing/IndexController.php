<?php

namespace App\Controller\CatListing;

use App\Core\View;
use App\Enum\CatListing\ListingStatus;
use App\Enum\HeaderItem;
use App\Presenter\CatListingPresenter;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;

class IndexController
{
    public function __invoke(): void
    {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: ' . u('/gatti'));
            exit;
        }

        $id = (int) $_GET['id'];

        $catListingRepository = new CatListingRepository();
        $photoRepository = new PhotoRepository();

        $cat = $catListingRepository->getCatById($id);
        if (!$cat) {
            header('Location: ' . u('/gatti'));
            exit;
        }

        $photos = $photoRepository->getPhotosByCat($id);

        $availableCats = $catListingRepository->getAvailableCats();
        shuffle($availableCats);
        $relatedCats = array_slice(
            array_values(array_filter($availableCats, fn($c) => $c->getId() !== $id)),
            0,
            4
        );

        $relatedPhotos = [];
        foreach ($relatedCats as $relatedCat) {
            $relatedPhotos[$relatedCat->getId()] = $photoRepository->getPhotosByCat($relatedCat->getId());
        }

        $galleryData = array_map(fn($p) => ['path' => u($p->getPath()), 'alt_text' => $p->getAltText()], $photos);
        $galleryJson = htmlspecialchars(json_encode($galleryData), ENT_QUOTES, 'UTF-8');
        $isAvailable = $cat->getStatus() === ListingStatus::Available;

        echo View::render('cat/index.php', [
            'pageTitle'        => 'Scheda di ' . $cat->getName(),
            'cat'              => $cat,
            'photos'           => $photos,
            'galleryJson'      => $galleryJson,
            'isAvailable'      => $isAvailable,
            'relatedCats'      => $relatedCats,
            'relatedPhotos'    => $relatedPhotos,
            'headerActiveItem' => HeaderItem::OurCats,
        ]);
    }
}
