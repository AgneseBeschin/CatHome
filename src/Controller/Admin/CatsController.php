<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\HeaderItem;
use App\Presenter\CatListingPresenter;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;
use App\Security\Authenticator;

class CatsController
{
    public function __invoke(): void
    {
        $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

        if (!Authenticator::isAdmin()) {
            // in AJAX un redirect farebbe finire l'homepage dentro la tabella: meglio un errore
            if ($isAjax) {
                http_response_code(403);
                exit;
            }
            header('Location: ' . u('/'));
            exit;
        }

        $catListingRepository = new CatListingRepository();
        $photoRepository      = new PhotoRepository();

        $activeFilters = $this->getActiveFilters();

        $cats   = $catListingRepository->getAllCats($activeFilters);
        $photos = [];
        foreach ($cats as $cat) {
            $photos[$cat->getId()] = $photoRepository->getPhotosByCat($cat->getId());
        }

        if ($isAjax) {
            echo View::render('admin/_cats_table.php', [
                'cats'          => $cats,
                'photos'        => $photos,
                'activeFilters' => $activeFilters,
            ]);
            return;
        }

        $presenter = new CatListingPresenter();
        $catalogoGatti = array_map(fn($c) => [
            'status' => $c->getStatus()->value,
            'razza'  => $c->getBreed()->value,
            'sesso'  => $c->getGender()->value,
            'taglia' => $c->getSize()?->value ?? '',
            'pelo'   => $c->getFurLength()?->value ?? '',
            'eta'    => $presenter->getAgeCategory($c->getBirthDate()),
        ], $catListingRepository->getAllCats());

        echo View::render('admin/cats.php', [
            'pageTitle'         => 'Gestione Gatti',
            'cats'              => $cats,
            'photos'            => $photos,
            'activeFilters'     => $activeFilters,
            'catalogoGattiJson' => json_encode($catalogoGatti, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'activeFiltersJson' => json_encode($activeFilters, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'headerActiveItem'  => HeaderItem::Admin,
            'adminActiveItem'   => AdminNavItem::Gatti,
        ]);
    }

    private function getActiveFilters(): array
    {
        $filters = [
            'status' => $_GET['status'] ?? '',
            'breed'  => $_GET['breed']  ?? '',
            'gender' => $_GET['gender'] ?? '',
            'age'    => $_GET['age']    ?? '',
            'fur'    => $_GET['fur']    ?? '',
            'size'   => $_GET['size']   ?? '',
        ];

        // is_string: con ?breed[]=x la query string produce un array e trim() andrebbe in errore fatale
        $filters = array_map(fn($value) => is_string($value) ? trim($value) : '', $filters);

        return array_filter($filters, fn($value) => $value !== '');
    }
}
