<?php

namespace App\Controller;

use App\Core\View;
use App\Entity\AdoptionRequest;
use App\Enum\AdoptionStatus;
use App\Enum\HeaderItem;
use App\Enum\CatListing\ListingStatus;
use App\Repository\AdoptionRequestRepository;
use App\Repository\CatListingRepository;
use App\Security\Authenticator;

class AdoptionController
{
    public function __invoke(): void
    {
        if (!Authenticator::check()) {
            header('Location: ' . u('/login'));
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            header('Location: ' . u('/gatti'));
            exit;
        }

        $catListingRepository = new CatListingRepository();
        $adoptionRequestRepository = new AdoptionRequestRepository();

        $cat = $catListingRepository->getCatById($id);
        if (!$cat) {
            header('Location: ' . u('/gatti'));
            exit;
        }

        $userId = Authenticator::id();
        $existing = $adoptionRequestRepository->findByUserAndCat($userId, $id);

        // Blocco che impedisce l'accesso al modulo se il gatto è stato adottato o non è disponibile.
        // Vale solo per chi una richiesta non ce l'ha: chi l'ha scritta deve poterla rileggere anche
        // dopo la decisione dell'admin, altrimenti perde un dato che ha inserito lui.
        if (!$existing && $cat->getStatus() !== ListingStatus::Available) {
            header('Location: ' . u('/dettaglio-gatto') . '?id=' . $id);
            exit;
        }

        // Una richiesta già accettata o rifiutata è sola lettura: l'admin ci ha basato una decisione
        // (e l'approvazione ha già marcato il gatto come adottato). Modificarla o cancellarla in
        // silenzio la falserebbe. Guardia lato server, non solo nel markup.
        $locked = $existing !== null && $existing->getStatus() !== AdoptionStatus::Pending;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $locked) {
            header('Location: ' . u('/adotta') . '?id=' . $id);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'save';

            if ($action === 'delete' && $existing) {
                $adoptionRequestRepository->delete($existing->getId(), $userId);
                header('Location: ' . u('/dettaglio-gatto') . '?id=' . $id);
                exit;
            }

            $disabilita = $this->textOrNull($_POST['disabilita_patologie'] ?? '');
            $allergia   = $this->radioOrNull($_POST['allergia'] ?? null);
            $desiderio  = $this->textOrNull($_POST['desiderio'] ?? '');
            $animali    = $this->textOrNull($_POST['animali_passati'] ?? '');
            $vet        = $this->radioOrNull($_POST['veterinario'] ?? null);
            $messaggio  = $this->textOrNull($_POST['messaggio'] ?? '');

            $errors = [];
            if ($disabilita === null || $allergia === null || $desiderio === null || $animali === null || $vet === null) {
                $errors[] = 'Tutti i campi sono obbligatori, ad eccezione delle domande o informazioni aggiuntive.';
            }

            if (!empty($errors)) {
                echo View::render('adoption/request_form.php', [
                    'pageTitle'        => 'Richiesta di Adozione per ' . $cat->getName(),
                    'cat'              => $cat,
                    'request'          => $existing,
                    'errors'           => $errors,
                    'locked'           => $locked,
                    'headerActiveItem' => HeaderItem::OurCats,
                ]);
                return;
            }

            $request = $existing ?? new AdoptionRequest();
            $request->setUserId($userId);
            $request->setListingId($id);
            if (!$existing) {
                $request->setStatus(AdoptionStatus::Pending);
            }
            $request->setDisabilitiesPathologies($this->textOrNull($_POST['disabilita_patologie'] ?? ''));
            $request->setAllergy($this->radioOrNull($_POST['allergia'] ?? null));
            $request->setDesire($this->textOrNull($_POST['desiderio'] ?? ''));
            $request->setPastPets($this->textOrNull($_POST['animali_passati'] ?? ''));
            $request->setVeterinarian($this->radioOrNull($_POST['veterinario'] ?? null));
            $request->setMessage($this->textOrNull($_POST['messaggio'] ?? ''));

            if ($existing) {
                $adoptionRequestRepository->update($request);
            } else {
                $adoptionRequestRepository->insert($request);
            }

            header('Location: ' . u('/adotta') . '?id=' . $id);
            exit;
        }

        echo View::render('adoption/request_form.php', [
            'pageTitle'        => 'Richiesta di Adozione per ' . $cat->getName(),
            'cat'              => $cat,
            'request'          => $existing,
            'errors'           => [],
            'locked'           => $locked,
            'headerActiveItem' => HeaderItem::OurCats,
        ]);
    }

    // mixed + is_string: un campo mandato come desiderio[]=x produce un array, e un array non è
    // assegnabile a un parametro tipizzato string/?string: PHP lancia TypeError prima ancora di
    // entrare nel metodo
    private function textOrNull(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : '';
        return $value === '' ? null : $value;
    }

    private function radioOrNull(mixed $value): ?bool
    {
        if ($value === 'si') return true;
        if ($value === 'no') return false;
        return null;
    }
}
