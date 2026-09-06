<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Enum\AdminNavItem;
use App\Enum\AdoptionStatus;
use App\Enum\HeaderItem;
use App\Repository\AdoptionRequestRepository;
use App\Repository\CatListingRepository;
use App\Security\Authenticator;

class AdoptionRequestDetailController
{
    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: ' . u('/'));
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            header('Location: ' . u('/admin/richieste'));
            exit;
        }

        $requestRepo = new AdoptionRequestRepository();
        $catRepo     = new CatListingRepository();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action  = $_POST['action'] ?? '';
            $summary = $requestRepo->findDetailById($id);

            if ($summary && $summary->request->getStatus() === AdoptionStatus::Pending) {
                if ($action === 'approva') {
                    $requestRepo->approve($id, Authenticator::id());
                    $catRepo->markAsAdopted($summary->cat->getId());
                    $requestRepo->rejectOtherPending($summary->cat->getId(), $id);
                } elseif ($action === 'rifiuta') {
                    $requestRepo->reject($id, Authenticator::id());
                }
            }

            header('Location: ' . u('/admin/richiesta') . '?id=' . $id);
            exit;
        }

        $summary = $requestRepo->findDetailById($id);
        if (!$summary) {
            header('Location: ' . u('/admin/richieste'));
            exit;
        }

        echo View::render('admin/adoption_request_detail.php', [
            'pageTitle'        => 'Dettaglio Richiesta #' . $id . ' - Admin',
            'summary'          => $summary,
            'headerActiveItem' => HeaderItem::Admin,
            'adminActiveItem'  => AdminNavItem::AdoptionRequests,
            'breadcrumbs'      => [
                ['href' => u('/admin/richieste'), 'label' => 'Richieste di adozione'],
                ['href' => '#', 'label' => 'Richiesta #' . $summary->request->getId()],
            ],
        ]);
    }
}
