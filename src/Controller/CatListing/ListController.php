<?php

namespace App\Controller\CatListing;

use App\Core\View;
use App\Enum\HeaderItem;
use App\Presenter\CatListingPresenter;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;

class ListController
{
    public function __invoke(): void
    {
        $activeFilters = $this->getActiveFilters();

        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json($activeFilters);
            return;
        }

        $catListingRepository = new CatListingRepository();
        $photoRepository = new PhotoRepository();

        $cats = $catListingRepository->getAvailableCats($activeFilters);
        $fullCatalog = $catListingRepository->getAvailableCats();

        $photos = [];
        foreach ($cats as $cat) {
            $photos[$cat->getId()] = $photoRepository->getPhotosByCat($cat->getId());
        }

        $presenter = new CatListingPresenter();

        $catalogoGatti = array_map(fn($c) => [
            'razza'  => $c->getBreed()->value,
            'sesso'  => $c->getGender()->value,
            'taglia' => $c->getSize()?->value ?? '',
            'pelo'   => $c->getFurLength()?->value ?? '',
            'eta'    => $presenter->getAgeCategory($c->getBirthDate()),
        ], $fullCatalog);

        $breadcrumbs = [
            ['href' => u('/'), 'label' => 'Home'],
            ['href' => '', 'label' => 'I nostri gatti'],
        ];

        echo View::render('cat/list.php', [
            'pageTitle'         => 'I nostri gatti',
            'cats'              => $cats,
            'photos'            => $photos,
            'catalogoGattiJson' => json_encode($catalogoGatti, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'activeFiltersJson' => json_encode($activeFilters, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'headerActiveItem'  => HeaderItem::OurCats,
            'breadcrumbs'       => $breadcrumbs,
        ]);
    }

    private function json(array $filters): void
    {
        $catListingRepository = new CatListingRepository();
        $photoRepository = new PhotoRepository();

        $cats = $catListingRepository->getAvailableCats($filters);

        $data = array_map(function ($cat) use ($photoRepository) {
            $firstPhoto = $photoRepository->getPhotosByCat($cat->getId())[0] ?? null;
            return [
                'id'        => $cat->getId(),
                'name'      => $cat->getName(),
                'breed'     => $cat->getBreed()->value,
                'gender'    => $cat->getGender()->value,
                'age'       => CatListingPresenter::calculateAge($cat->getBirthDate()),
                'size'      => $cat->getSize()?->value ?? null,
                'fur'       => $cat->getFurLength()?->value ?? null,
                'photo'     => u($firstPhoto?->getPath() ?? '/media/images/default-cat.jpg'),
                'photo_alt' => $firstPhoto?->getAltText() ?? '',
                'url'       => u('/dettaglio-gatto') . '?id=' . $cat->getId(),
            ];
        }, $cats);

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
    }

    private function getActiveFilters(): array
    {
        $filters = [
            'breed'  => $_GET['breed'] ?? '',
            'gender'  => $_GET['gender'] ?? '',
            'age'    => $_GET['age'] ?? '',
            'fur'   => $_GET['fur'] ?? '',
            'size' => $_GET['size'] ?? '',
        ];

        // is_string: con ?breed[]=x la query string produce un array e trim() andrebbe in errore fatale
        $filters = array_map(fn($value) => is_string($value) ? trim($value) : '', $filters);

        return array_filter($filters, fn($value) => $value !== '');
    }
}