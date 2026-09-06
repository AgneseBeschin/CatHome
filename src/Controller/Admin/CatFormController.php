<?php

namespace App\Controller\Admin;

use App\Core\View;
use App\Entity\CatListing;
use App\Entity\Photo;
use App\Enum\AdminNavItem;
use App\Enum\CatListing\Breed;
use App\Enum\CatListing\CoatColor;
use App\Enum\CatListing\EyeColor;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\ListingStatus;
use App\Enum\CatListing\Size;
use App\Enum\HeaderItem;
use App\Repository\AdoptionRequestRepository;
use App\Repository\CatListingRepository;
use App\Repository\PhotoRepository;
use App\Security\Authenticator;
use DateTimeImmutable;

class CatFormController
{
    private const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;

    // devono restare entro le colonne: descrizione è TEXT (65535 byte), foto.alt_text è varchar(100)
    private const MAX_DESCRIPTION_LENGTH = 2000;

    private const MAX_ALT_LENGTH = 100;

    private const UPLOAD_DIR = __DIR__ . '/../../../public/media/uploads/';

    public function __invoke(): void
    {
        if (!Authenticator::isAdmin()) {
            header('Location: ' . u('/'));
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // oltre post_max_size PHP svuota $_POST e $_FILES: senza questo controllo l'invio
            // finirebbe nel redirect finale, senza salvare nulla e senza dirlo a chi compila
            if (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                $this->redirectWithErrors([
                    'Le foto superano il limite di ' . ini_get('post_max_size')
                    . 'B per invio: nulla è stato salvato. Caricane una alla volta, oppure riducine le dimensioni, e riprova.',
                ], $id);
            }

            $action = $_POST['action'] ?? '';

            if ($action === 'elimina') {
                $this->handleDelete($id);
            } elseif ($action === 'salva') {
                $this->handleSave($id); // esce sempre con un redirect
            }

            header('Location: ' . u('/admin/gatti'));
            exit;
        }

        $this->renderForm($id);
    }

    private function handleDelete(?int $id): void
    {
        if (!$id) {
            return;
        }

        $repo = new CatListingRepository();
        if (!$repo->getCatById($id)) {
            return;
        }

        // La FK su richiesta_adozione è ON DELETE RESTRICT: il DB rifiuterebbe comunque la
        // DELETE. Il conteggio serve a dirlo all'admin con parole sue invece di far fallire
        // la query, e a non lasciargli distruggere richieste scritte dagli utenti.
        $requests = (new AdoptionRequestRepository())->countByCat($id);
        if ($requests) {
            $this->redirectWithErrors([
                'Annuncio non eliminato: ' . self::describeRequests($requests)
                . '. Gestisci o elimina le richieste prima, oppure imposta lo stato "non disponibile"'
                . ' per toglierlo dal catalogo conservandone lo storico.',
            ], $id, false);
        }

        if (!$repo->delete($id)) {
            $this->redirectWithErrors(['Eliminazione non riuscita. Riprova.'], $id, false);
        }
    }

    /**
     * @param array<string,int> $counts stato => numero
     */
    private static function describeRequests(array $counts): string
    {
        $detail = [];
        foreach ($counts as $status => $n) {
            $detail[] = $n . ' in stato «' . $status . '»';
        }

        return 'richieste di adozione collegate: ' . array_sum($counts)
            . ' (' . implode(', ', $detail) . ')';
    }

    private function handleSave(?int $id): void
    {
        $catRepo  = new CatListingRepository();
        $existing = $id ? $catRepo->getCatById($id) : null;

        if ($id && !$existing) {
            header('Location: ' . u('/admin/gatti'));
            exit;
        }

        $nome        = $this->text($_POST['nome'] ?? null);
        $sesso       = Gender::tryFrom($this->text($_POST['sesso'] ?? null));
        $dataNascita = $this->text($_POST['data_nascita'] ?? null);
        $descrizione = $this->text($_POST['descrizione'] ?? null);

        $errors = [];

        if ($nome === '') {
            $errors[] = 'Il nome è obbligatorio.';
        } elseif (mb_strlen($nome) > 50) {
            $errors[] = 'Il nome non può superare i 50 caratteri.';
        } elseif ($catRepo->existsByName($nome, $id)) {
            $errors[] = 'Esiste già un annuncio con questo nome.';
        }

        if (!$sesso) {
            $errors[] = 'Il sesso è obbligatorio.';
        }

        $birthDate = DateTimeImmutable::createFromFormat('Y-m-d', $dataNascita) ?: null;
        if ($dataNascita === '') {
            $errors[] = 'La data di nascita è obbligatoria.';
        } elseif (!$birthDate || $birthDate->format('Y-m-d') !== $dataNascita) {
            $errors[]  = 'La data di nascita non è valida.';
            $birthDate = null;
        } elseif ($birthDate > new DateTimeImmutable()) {
            $errors[]  = 'La data di nascita non può essere nel futuro.';
            $birthDate = null;
        }

        if ($descrizione === '') {
            $errors[] = 'La descrizione è obbligatoria.';
        } elseif (mb_strlen($descrizione) > self::MAX_DESCRIPTION_LENGTH) {
            $errors[] = 'La descrizione non può superare i ' . self::MAX_DESCRIPTION_LENGTH . ' caratteri.';
        }

        if (!empty($errors)) {
            $this->redirectWithErrors($errors, $id);
        }

        $cat = (new CatListing())
            ->setName($nome)
            ->setBreed(Breed::tryFrom($this->text($_POST['razza'] ?? null)) ?? Breed::Unknown)
            ->setGender($sesso)
            ->setBirthDate($birthDate)
            ->setCoatColor(CoatColor::tryFrom($this->text($_POST['manto'] ?? null)))
            ->setFurLength(FurLength::tryFrom($this->text($_POST['pelo'] ?? null)))
            ->setEyeColor(EyeColor::tryFrom($this->text($_POST['occhi'] ?? null)))
            ->setSize(Size::tryFrom($this->text($_POST['taglia'] ?? null)))
            ->setDescription($descrizione)
            ->setStatus(ListingStatus::tryFrom($this->text($_POST['status'] ?? null)) ?? ListingStatus::Available)
            ->setIsNeutered(isset($_POST['sterilizzazione']))
            ->setHasMicrochip(isset($_POST['microchip']))
            ->setIsVaccinated(isset($_POST['vaccino']))
            ->setPublisherId($existing ? $existing->getPublisherId() : Authenticator::id());

        if ($existing) {
            $catId = $id;
            $saved = $catRepo->update($cat->setId($id));
        } else {
            $catId = $catRepo->create($cat);
            $saved = $catId > 0;
        }

        if (!$saved) {
            $this->redirectWithErrors(['Salvataggio non riuscito. Riprova.'], $id);
        }

        // gli errori di caricamento non annullano il salvataggio: si mostrano accanto al messaggio di successo
        $uploadErrors = $this->handlePhotos($catId, $nome);
        if (!empty($uploadErrors)) {
            $_SESSION['cat_form_errors'] = $uploadErrors;
        }

        header('Location: ' . u('/admin/gatto') . '?id=' . $catId . '&saved=1');
        exit;
    }

    /**
     * @return string[] errori di caricamento delle nuove foto
     */
    private function handlePhotos(int $catId, string $catName): array
    {
        $photoRepo = new PhotoRepository();
        $errors    = [];

        $eliminate = array_map('intval', (array) ($_POST['foto_elimina'] ?? []));
        foreach ($eliminate as $photoId) {
            $photoRepo->delete($photoId, $catId);
        }

        $n = 0;
        foreach ((array) ($_POST['foto_alt'] ?? []) as $photoId => $alt) {
            $n++;
            if (in_array((int) $photoId, $eliminate, true)) {
                continue;
            }
            $photoRepo->updateAltText(
                (int) $photoId,
                $catId,
                $this->altText($alt, $catName, 'la foto n. ' . $n, $errors)
            );
        }

        $files = $_FILES['nuove_foto'] ?? null;
        if (!isset($files['name']) || !is_array($files['name'])) {
            return $errors;
        }

        foreach (array_keys($files['name']) as $i) {
            $uploadError = $files['error'][$i] ?? UPLOAD_ERR_NO_FILE;
            $label       = 'la foto n. ' . ((int) $i + 1);

            if ($uploadError === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($uploadError !== UPLOAD_ERR_OK) {
                $errors[] = 'Non è stato possibile caricare ' . $label . '.';
                continue;
            }

            if (($files['size'][$i] ?? 0) > self::MAX_UPLOAD_BYTES) {
                $errors[] = ucfirst($label) . ' supera i 2 MB e non è stata caricata.';
                continue;
            }

            // il tipo si verifica sul contenuto reale, non sul nome o sul mime inviati dal client
            $imageInfo = getimagesize($files['tmp_name'][$i]);
            $extension = match ($imageInfo[2] ?? null) {
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG  => 'png',
                IMAGETYPE_WEBP => 'webp',
                default        => null,
            };

            if ($extension === null) {
                $errors[] = 'Formato non valido per ' . $label . ': sono ammessi solo JPG, PNG e WebP.';
                continue;
            }

            $filename = bin2hex(random_bytes(8)) . '.' . $extension;
            if (!move_uploaded_file($files['tmp_name'][$i], self::UPLOAD_DIR . $filename)) {
                $errors[] = 'Non è stato possibile salvare ' . $label . '.';
                continue;
            }

            $photoRepo->create(
                (new Photo())
                    ->setIdListing($catId)
                    ->setPath('/media/uploads/' . $filename)
                    ->setAltText($this->altText($_POST['nuove_alt'][$i] ?? null, $catName, $label, $errors))
            );
        }

        return $errors;
    }

    private function renderForm(?int $id): void
    {
        $cat      = null;
        $photos   = [];
        $requests = [];

        if ($id) {
            $cat = (new CatListingRepository())->getCatById($id);
            if (!$cat) {
                header('Location: ' . u('/admin/gatti'));
                exit;
            }
            $photos   = (new PhotoRepository())->getPhotosByCat($id);
            $requests = (new AdoptionRequestRepository())->countByCat($id);
        }

        $errors = $_SESSION['cat_form_errors'] ?? [];
        $old    = $_SESSION['cat_form_old'] ?? [];
        unset($_SESSION['cat_form_errors'], $_SESSION['cat_form_old']);

        echo View::render('admin/cat_form.php', [
            'pageTitle'        => $cat ? 'Modifica annuncio' : 'Nuovo annuncio',
            'cat'              => $cat,
            'photos'           => $photos,
            'deleteWarning'    => $requests ? self::describeRequests($requests) : null,
            'errors'           => $errors,
            'old'              => $old,
            'saved'            => isset($_GET['saved']),
            'headerActiveItem' => HeaderItem::Admin,
            'adminActiveItem'  => AdminNavItem::Gatti,
            'breadcrumbs'      => [
                ['href' => u('/admin/gatti'), 'label' => 'Gestione gatti'],
                ['href' => '', 'label' => $cat ? 'Modifica ' . $cat->getName() : 'Nuovo annuncio'],
            ],
        ]);
    }

    /**
     * @param bool $keepOld false quando il POST non è il form di modifica (es. l'eliminazione):
     *                      ripopolare i campi con quel $_POST li svuoterebbe
     */
    private function redirectWithErrors(array $errors, ?int $id, bool $keepOld = true): void
    {
        $_SESSION['cat_form_errors'] = $errors;
        if ($keepOld) {
            $_SESSION['cat_form_old'] = $_POST;
        }

        header('Location: ' . u('/admin/gatto') . ($id ? '?id=' . $id : ''));
        exit;
    }

    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /**
     * Testo alternativo di una foto: vuoto o troppo lungo ricade sul nome del gatto, che sta
     * sempre nella colonna (max 50 caratteri). Nessuna immagine resta senza descrizione.
     *
     * @param string[] $errors raccoglie i messaggi da mostrare accanto al salvataggio
     */
    private function altText(mixed $value, string $fallback, string $label, array &$errors): string
    {
        $alt = $this->text($value);

        if ($alt === '') {
            return $fallback;
        }

        if (mb_strlen($alt) > self::MAX_ALT_LENGTH) {
            $errors[] = 'Testo alternativo troppo lungo per ' . $label . ' (massimo '
                . self::MAX_ALT_LENGTH . ' caratteri): è stato usato il nome del gatto.';
            return $fallback;
        }

        return $alt;
    }
}
