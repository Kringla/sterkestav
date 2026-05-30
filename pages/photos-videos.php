<?php
/**
 * Photos and Videos – Foto og video (Galleriet)
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'Foto og video');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$honoraryMembers  = loadGalleryItems('photos-videos', 'honorary');
$admiralAssemblies = loadGalleryItems('photos-videos', 'admiral');
$skiFestivals     = loadGalleryItems('photos-videos', 'festivals');

$videos = [
    ['file' => 'OverekkStaven.mp4',    'title' => 'Fra Skifestivalen 2001', 'desc' => 'Etter overrekkelsen av Staven til Skimuseet'],
    ['file' => 'Skifest-2007.mp4',     'title' => 'Fra Skifestivalen 2007', 'desc' => ''],
    ['file' => 'Skifest2001.mp4',      'title' => 'Overrekkelsen',          'desc' => 'Fra overrekkelsen av Staven til Skimuseet'],
    ['file' => '20230309_165826.mp4',  'title' => 'Flaggheis 2023',         'desc' => 'Flaggheis, Skifestivalen 2023'],
];

// Shared gallery-item renderer
function galleryItem(array $img): string {
    $url  = assetUrl('images/' . $img['file']);
    $cap  = e($img['caption'] ?? '');
    $html = '<div class="gallery-item" data-bs-toggle="modal" data-bs-target="#lightboxModal"'
          . ' data-img="' . $url . '" data-caption="' . $cap . '">'
          . '<img src="' . $url . '" alt="' . $cap . '" loading="lazy">';
    if (!empty($img['caption'])) {
        $html .= '<div class="gallery-caption">' . $cap . '</div>';
    }
    $html .= '</div>';
    return $html;
}
?>

<div class="page-header">
    <h1>Galleriet</h1>
    <p class="hero-subtitle">Historiske bilder, klipp og videoer. Ofte vakre, aldri 100% oppdaterte!</p>
</div>

<!-- Photo galleries -->
<section class="content-section" id="gallery">
    <div class="container">
        <h4 class="section-title text-center">Fotogalleri</h4>
        <p class="text-center content-text mb-4">
            Klikk p&aring; bildene for &aring; f&aring; de i full st&oslash;rrelse. Alle bildene &ndash; og flere til &ndash;
            kan f&aring;s ved henvendelse til <a href="mailto:webmaster@sterkestav.no">webmaster@sterkestav.no</a>.
        </p>
        <hr style="border-color:var(--white); width:12%; margin:0 auto 2.5rem; opacity:.3;">

        <!-- Honorary members -->
        <h2 class="section-title text-center" style="font-size:2rem;">Noen &aelig;resmedl&oslash;pere</h2>
        <div class="gallery-grid cols-4 mb-3">
            <?php foreach ($honoraryMembers as $img): ?>
                <?= galleryItem($img) ?>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mb-5">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="photos-videos" data-grid="honorary"
                        data-gridname="Æresmedlemmer">+ Legg til bilde</button>
            </div>
        <?php else: ?>
            <div class="mb-5"></div>
        <?php endif; ?>

        <!-- Admiral assemblies -->
        <h2 class="section-title text-center" style="font-size:2rem;">Fra Admiralforsamlinger</h2>
        <div class="gallery-grid cols-3 mb-3">
            <?php foreach ($admiralAssemblies as $img): ?>
                <?= galleryItem($img) ?>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mb-5">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="photos-videos" data-grid="admiral"
                        data-gridname="Admiralforsamlinger">+ Legg til bilde</button>
            </div>
        <?php else: ?>
            <div class="mb-5"></div>
        <?php endif; ?>

        <!-- Ski festivals -->
        <h2 class="section-title text-center" style="font-size:2rem;">Fra Skifestivaler &ndash; f&oslash;r, under og etter</h2>
        <div class="gallery-grid cols-5 mb-3">
            <?php foreach ($skiFestivals as $img): ?>
                <?= galleryItem($img) ?>
            <?php endforeach; ?>
        </div>
        <?php if (canManageGallery()): ?>
            <div class="text-center mb-4">
                <button class="btn-outline-gold btn-add-gallery"
                        data-page="photos-videos" data-grid="festivals"
                        data-gridname="Skifestivaler">+ Legg til bilde</button>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Videos -->
<section class="content-section">
    <div class="container">
        <div class="video-section">
            <h4 class="section-title text-center">Videosnutter</h4>
            <hr style="border-color:#6EC1E4; width:40%; margin:0 auto 2rem;">
            <div class="row">
                <?php foreach ($videos as $v): ?>
                    <div class="col-lg-6 mb-4">
                        <div class="video-card">
                            <h5><?= e($v['title']) ?></h5>
                            <?php if ($v['desc']): ?>
                                <p><?= e($v['desc']) ?></p>
                            <?php endif; ?>
                            <video controls preload="metadata">
                                <source src="<?= assetUrl('videos/' . $v['file']) ?>" type="video/mp4">
                            </video>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/gallery-modal.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
