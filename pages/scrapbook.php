<?php
/**
 * Scrap Book – Memorabilia
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'Scrap Book');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$clippings = loadGalleryItems('scrapbook', 'clippings');
$letters   = loadGalleryItems('scrapbook', 'letters');
$speeches  = loadGalleryItems('scrapbook', 'speeches');
?>

<div class="page-header">
    <h1>Memorabilia</h1>
    <p class="hero-subtitle">Vakre, historiske, 100% oppdaterte <em>(&ndash; sjeldent fenomen!)</em></p>
    <p class="hero-text" style="color:#FFE151;">
        Du kan sl&aring; av/pause musikken med kontrollene i neste seksjon.
    </p>
</div>

<!-- Audio + Intro -->
<section class="content-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-3 text-center">
                    <audio controls loop>
                        <source src="<?= assetUrl('audio/Holmenko.mp3') ?>" type="audio/mpeg">
                    </audio>
                </div>
                <div class="content-text">
                    <p>
                        &laquo;Memorabilia&raquo; er et fint ord for det meste.
                        Her betyr det &laquo;Ting verdt &aring; huske&raquo; og det er mye her som er verdt
                        &aring; huske &ndash; enten man husker det eller ei!
                    </p>
                    <p>Her finner du:</p>
                    <ul>
                        <li>Avisutklipp m.m.</li>
                        <li>Brev</li>
                        <li>Taler og sanger</li>
                        <li>Jubileumsskrift ved 100-&aring;rs jubileet</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newspaper clippings -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Avisutklipp og bilder fra tidligere tider</h4>
        <p class="text-center content-text mb-4">Klikk p&aring; et bilde for &aring; se det i full st&oslash;rrelse.</p>
        <div class="gallery-grid cols-4 gallery-grid--top">
            <?php foreach ($clippings as $img): ?>
                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#lightboxModal"
                     data-img="<?= assetUrl('images/' . e($img['file'])) ?>"
                     data-caption="<?= e($img['caption']) ?>">
                    <img src="<?= assetUrl('images/' . e($img['file'])) ?>"
                         alt="<?= e($img['caption']) ?>" loading="lazy">
                    <?php if ($img['caption']): ?>
                        <div class="gallery-caption"><?= e($img['caption']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mt-3">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="scrapbook" data-grid="clippings"
                        data-gridname="Avisutklipp">+ Legg til bilde</button>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Historic letters -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Historiske brev</h4>
        <p class="text-center content-text mb-4">Klikk p&aring; et brev for &aring; lese det i full st&oslash;rrelse.</p>
        <div class="gallery-grid cols-4 gallery-grid--top">
            <?php foreach ($letters as $img): ?>
                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#lightboxModal"
                     data-img="<?= assetUrl('images/' . e($img['file'])) ?>"
                     data-caption="<?= e($img['caption']) ?>">
                    <img src="<?= assetUrl('images/' . e($img['file'])) ?>"
                         alt="<?= e($img['caption']) ?>" loading="lazy">
                    <?php if ($img['caption']): ?>
                        <div class="gallery-caption"><?= e($img['caption']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mt-3">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="scrapbook" data-grid="letters"
                        data-gridname="Historiske brev">+ Legg til bilde</button>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Speeches and songs -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Minneverdige taler og sanger</h4>
        <div class="content-text mb-4">
            <p>
                Her finner du Kais tale til Staven fra Admiralforsamlingen i 2000.
                Diktet til Annan Knutsen, likeledes fra 2000.
                Jokkums sang til Staven fra 2001.
                &laquo;Stavens kvinner&raquo;, og mere til.
                Klikk p&aring; et bilde for &aring; lese det i full st&oslash;rrelse.
            </p>
        </div>
        <div class="gallery-grid cols-5 gallery-grid--top mb-4">
            <?php foreach ($speeches as $img): ?>
                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#lightboxModal"
                     data-img="<?= assetUrl('images/' . e($img['file'])) ?>"
                     data-caption="<?= e($img['caption']) ?>">
                    <img src="<?= assetUrl('images/' . e($img['file'])) ?>"
                         alt="<?= e($img['caption']) ?>" loading="lazy">
                    <?php if ($img['caption']): ?>
                        <div class="gallery-caption"><?= e($img['caption']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mb-4">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="scrapbook" data-grid="speeches"
                        data-gridname="Taler og sanger">+ Legg til bilde</button>
            </div>
        <?php endif; ?>

        <!-- PDF accordion -->
        <div class="accordion content-accordion" id="speechesAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#speech1">
                        Tale til Staven ved 90 &aring;rs jubileet
                    </button>
                </h2>
                <div id="speech1" class="accordion-collapse collapse" data-bs-parent="#speechesAccordion">
                    <div class="accordion-body">
                        <a href="<?= assetUrl('documents/TaleJubStaven2005_RWiik.pdf') ?>" target="_blank">
                            &Aring;pne tale (PDF) &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#speech2">
                        Tale til Staven ved 100 &aring;rs jubileet
                    </button>
                </h2>
                <div id="speech2" class="accordion-collapse collapse" data-bs-parent="#speechesAccordion">
                    <div class="accordion-body">
                        <a href="<?= assetUrl('documents/Staven-2015-President-Gerhard.pdf') ?>" target="_blank">
                            &Aring;pne tale (PDF) &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#speech3">
                        Tale til Erik K ved utnevnelse til &aelig;resmedlem
                    </button>
                </h2>
                <div id="speech3" class="accordion-collapse collapse" data-bs-parent="#speechesAccordion">
                    <div class="accordion-body">
                        <a href="<?= assetUrl('documents/ERIK-KRUSE-aeresmedlem.pdf') ?>" target="_blank">
                            &Aring;pne tale (PDF) &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#speech4">
                        Bysseguttens to oratorier
                    </button>
                </h2>
                <div id="speech4" class="accordion-collapse collapse" data-bs-parent="#speechesAccordion">
                    <div class="accordion-body">
                        <a href="<?= assetUrl('documents/Bysseguttens-Skifestival-oratorium.pdf') ?>" target="_blank">
                            Skifestival-oratoriet (PDF) &rarr;
                        </a><br>
                        <a href="<?= assetUrl('documents/Bysseguttens-Admiralforsamlings-oratorium.pdf') ?>" target="_blank">
                            Admiralforsamlings-oratoriet (PDF) &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Byssegutten image -->
        <div class="mt-4">
            <div class="gallery-item d-inline-block" style="aspect-ratio:auto; width:225px;"
                 data-bs-toggle="modal" data-bs-target="#lightboxModal"
                 data-img="<?= assetUrl('images/byssegutten.jpg') ?>"
                 data-caption="Byssegutten Ragnar Beck">
                <img src="<?= assetUrl('images/byssegutten.jpg') ?>" alt="Byssegutten Ragnar Beck"
                     class="img-fluid rounded" style="width:100%; height:auto; object-fit:unset;">
                <div class="gallery-caption">Byssegutten Ragnar Beck</div>
            </div>
        </div>
    </div>
</section>

<!-- Jubilee publication -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Jubileumsskrift ved 100 &aring;rs jubileet</h4>
        <div class="content-text mb-3">
            <p>
                I forbindelse med 100-&aring;rs jubileet i 2015 utga Staven et jubileumsskrift.
                Den ble, naturlig nok, skrevet av Stavens mangesl&oslash;per.
            </p>
        </div>
        <iframe class="pdf-viewer" src="<?= assetUrl('documents/Staven-100-ar-jubileumsskrift.pdf') ?>"
                style="height:900px;" title="Jubileumsskrift 100 &aring;r"></iframe>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/gallery-modal.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
