<?php

use App\Enum\CatListing\Breed;
use App\Enum\CatListing\CoatColor;
use App\Enum\CatListing\EyeColor;
use App\Enum\CatListing\FurLength;
use App\Enum\CatListing\Gender;
use App\Enum\CatListing\ListingStatus;
use App\Enum\CatListing\Size;

/** @var \App\Entity\CatListing|null $cat */
/** @var \App\Entity\Photo[] $photos */
/** @var string|null $deleteWarning richieste che bloccano l'eliminazione, già descritte */
/** @var string[] $errors */
/** @var array $old */
/** @var bool $saved */

$hasOld = !empty($old);

$esc = fn(?string $s): string => htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');

/* $old arriva grezzo da $_POST, quindi ogni valore va normalizzato prima dell'uso */
$fromOld    = fn(string $key): ?string => is_scalar($old[$key] ?? null) ? (string) $old[$key] : null;
$oldArray   = fn(string $key): array => is_array($old[$key] ?? null) ? $old[$key] : [];
$oldAlt     = $oldArray('foto_alt');
$oldDelete  = $oldArray('foto_elimina');
$oldNewAlt  = $oldArray('nuove_alt');

$nome        = $fromOld('nome')         ?? $cat?->getName()                    ?? '';
$razza       = $fromOld('razza')        ?? $cat?->getBreed()->value            ?? Breed::Unknown->value;
$sesso       = $fromOld('sesso')        ?? $cat?->getGender()->value           ?? '';
$dataNascita = $fromOld('data_nascita') ?? $cat?->getBirthDate()?->format('Y-m-d') ?? '';
$manto       = $fromOld('manto')        ?? $cat?->getCoatColor()?->value       ?? '';
$pelo        = $fromOld('pelo')         ?? $cat?->getFurLength()?->value       ?? '';
$occhi       = $fromOld('occhi')        ?? $cat?->getEyeColor()?->value        ?? '';
$taglia      = $fromOld('taglia')       ?? $cat?->getSize()?->value            ?? '';
$status      = $fromOld('status')       ?? $cat?->getStatus()->value           ?? ListingStatus::Available->value;
$descrizione = $fromOld('descrizione')  ?? $cat?->getDescription()             ?? '';

$sterilizzazione = $hasOld ? isset($old['sterilizzazione']) : (bool) $cat?->isNeutered();
$microchip       = $hasOld ? isset($old['microchip'])       : (bool) $cat?->isHasMicrochip();
$vaccino         = $hasOld ? isset($old['vaccino'])         : (bool) $cat?->isVaccinated();

/** Stampa le <option> di un enum, marcando come selected quella che corrisponde a $current. */
$options = function (array $cases, string $current, ?string $emptyLabel = null) use ($esc): string {
    $html = $emptyLabel === null ? '' : '<option value="">' . $esc($emptyLabel) . '</option>';
    foreach ($cases as $case) {
        $html .= '<option value="' . $esc($case->value) . '"'
            . ($case->value === $current ? ' selected="selected"' : '') . '>'
            . $esc($case->value) . '</option>';
    }
    return $html;
};

$formAction = u('/admin/gatto') . ($cat === null ? '' : '?id=' . $cat->getId());

require __DIR__ . '/../partials/_header.php';
?>

<main id="main-content" class="page-container admin-layout">
    <?php require __DIR__ . '/_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-page-header">
            <h1>
                <?= $cat === null ? 'Nuovo annuncio' : 'Modifica annuncio: ' . $esc($cat->getName()) ?>
            </h1>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="login-error" role="alert">
                <?php foreach ($errors as $err): ?>
                    <p><?= $esc($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($saved)): ?>
            <p class="admin-form-notice" role="status">Annuncio salvato.</p>
        <?php endif; ?>

        <div class="adoption-card">

            <form method="POST" action="<?= $esc($formAction) ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" value="salva"/>

                <div class="adoption-field">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" maxlength="50" value="<?= $esc($nome) ?>" required="required"/>
                </div>

                <div class="adoption-field">
                    <label for="razza">Razza</label>
                    <select id="razza" name="razza">
                        <?= $options(Breed::cases(), $razza) ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="sesso">Sesso</label>
                    <select id="sesso" name="sesso" required="required">
                        <?= $options(Gender::cases(), $sesso, $cat === null ? 'Seleziona…' : null) ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="data_nascita">Data di nascita</label>
                    <input type="date" id="data_nascita" name="data_nascita" value="<?= $esc($dataNascita) ?>" required="required"/>
                </div>

                <div class="adoption-field">
                    <label for="manto">Manto</label>
                    <select id="manto" name="manto">
                        <?= $options(CoatColor::cases(), $manto, '—') ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="pelo">Lunghezza del pelo</label>
                    <select id="pelo" name="pelo">
                        <?= $options(FurLength::cases(), $pelo, '—') ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="occhi">Colore degli occhi</label>
                    <select id="occhi" name="occhi">
                        <?= $options(EyeColor::cases(), $occhi, '—') ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="taglia">Taglia</label>
                    <select id="taglia" name="taglia">
                        <?= $options(Size::cases(), $taglia, '—') ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="status">Stato dell'annuncio</label>
                    <select id="status" name="status">
                        <?= $options(ListingStatus::cases(), $status) ?>
                    </select>
                </div>

                <div class="adoption-field">
                    <label for="descrizione">Descrizione</label>
                    <textarea id="descrizione" name="descrizione" rows="5" maxlength="2000" required="required"><?= $esc($descrizione) ?></textarea>
                </div>

                <fieldset class="adoption-field admin-form-fieldset">
                    <legend>Stato sanitario</legend>
                    <div class="radio-group">
                        <label for="sterilizzazione">
                            <input type="checkbox" id="sterilizzazione" name="sterilizzazione" value="1" <?= $sterilizzazione ? 'checked="checked"' : '' ?>/>
                            Sterilizzato
                        </label>
                        <label for="microchip">
                            <input type="checkbox" id="microchip" name="microchip" value="1" <?= $microchip ? 'checked="checked"' : '' ?>/>
                            Microchip
                        </label>
                        <label for="vaccino">
                            <input type="checkbox" id="vaccino" name="vaccino" value="1" <?= $vaccino ? 'checked="checked"' : '' ?>/>
                            Vaccinato
                        </label>
                    </div>
                </fieldset>

                <fieldset class="admin-form-photos">
                    <legend>Foto</legend>

                    <?php $n = 0; foreach ($photos as $photo): $n++; $pid = $photo->getId(); ?>
                        <div class="admin-photo-row">
                            <img
                                src="<?= $esc(u($photo->getPath())) ?>"
                                alt="<?= $esc($photo->getAltText()) ?>"
                                class="admin-thumb"
                                loading="lazy"
                            />
                            <div class="admin-photo-field">
                                <label for="foto-alt-<?= $pid ?>">Testo alternativo foto <?= $n ?></label>
                                <input
                                    type="text"
                                    id="foto-alt-<?= $pid ?>"
                                    name="foto_alt[<?= $pid ?>]"
                                    maxlength="100"
                                    value="<?= $esc(is_scalar($oldAlt[$pid] ?? null) ? (string) $oldAlt[$pid] : $photo->getAltText()) ?>"
                                />
                            </div>
                            <div class="admin-photo-delete">
                                <input
                                    type="checkbox"
                                    id="foto-elimina-<?= $pid ?>"
                                    name="foto_elimina[]"
                                    value="<?= $pid ?>"
                                    <?= in_array((string) $pid, array_map('strval', $oldDelete), true) ? 'checked="checked"' : '' ?>
                                />
                                <label for="foto-elimina-<?= $pid ?>">Elimina foto <?= $n ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <p class="admin-form-hint" id="nuove-foto-hint">
                        Formati ammessi: JPEG, PNG o WebP, fino a 2&#160;MB per file.
                        Se lasci vuoto il testo alternativo viene usato il nome del gatto.
                    </p>

                    <?php for ($i = 0; $i < 3; $i++): ?>
                        <div class="admin-photo-row">
                            <div class="admin-photo-field">
                                <label for="nuova-foto-<?= $i ?>">Nuova foto <?= $i + 1 ?></label>
                                <input
                                    type="file"
                                    id="nuova-foto-<?= $i ?>"
                                    name="nuove_foto[]"
                                    accept="image/jpeg,image/png,image/webp"
                                    aria-describedby="nuove-foto-hint"
                                />
                            </div>
                            <div class="admin-photo-field">
                                <label for="nuova-alt-<?= $i ?>">Testo alternativo nuova foto <?= $i + 1 ?></label>
                                <input
                                    type="text"
                                    id="nuova-alt-<?= $i ?>"
                                    name="nuove_alt[]"
                                    maxlength="100"
                                    value="<?= $esc(is_scalar($oldNewAlt[$i] ?? null) ? (string) $oldNewAlt[$i] : '') ?>"
                                />
                            </div>
                        </div>
                    <?php endfor; ?>
                </fieldset>

                <?php if ($cat !== null): ?>
                    <p class="admin-form-hint" id="elimina-hint">
                        <?php if ($deleteWarning !== null): ?>
                            Questo annuncio non può essere eliminato: <?= $esc($deleteWarning) ?>.
                            Gestisci o elimina le richieste prima, oppure imposta lo stato &#171;non
                            disponibile&#187; per toglierlo dal catalogo conservandone lo storico.
                        <?php else: ?>
                            L&#8217;eliminazione è definitiva e rimuove anche le
                            <?= count($photos) ?> foto dell&#8217;annuncio, file su disco compresi.
                        <?php endif; ?>
                    </p>
                <?php endif; ?>

                <div class="adoption-actions">
                    <?php if ($cat !== null): ?>
                        <button type="submit" form="cat-delete-form" class="btn-reject" aria-describedby="elimina-hint">Elimina annuncio</button>
                    <?php endif; ?>
                    <a href="<?= u('/admin/gatti') ?>" class="reset-filter-action">Annulla</a>
                    <button type="submit" class="btn-form-save">Salva</button>
                </div>
            </form>

            <?php if ($cat !== null): ?>
                <form id="cat-delete-form" method="POST" action="<?= u('/admin/gatto') ?>?id=<?= $cat->getId() ?>" class="form-hidden">
                    <input type="hidden" name="action" value="elimina"/>
                </form>
            <?php endif; ?>

        </div>

    </div>
</main>

<?php require __DIR__ . '/../partials/_footer.html' ?>
