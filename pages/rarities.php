<?php
/**
 * Rarities – Andre rariteter
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'Andre rariteter');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$nansenItems = loadGalleryItems('rarities', 'nansen');
?>

<div class="page-header">
    <h1>Andre rariteter og funn</h1>
    <p class="hero-text">
        Utklipp, videoer og andre rariteter som muligens kan v&aelig;re av interesse for medl&oslash;perne.
        <br>(Videoene finnes nederst p&aring; siden.)
    </p>
</div>

<!-- Content: Nansen + Ord til ettertanke -->
<section class="content-section">
    <div class="container">
        <div class="row g-4">
            <!-- Left column: Nansen -->
            <div class="col-lg-7">
                <h2 class="section-title">Staven tok opp hansken &ndash; kastet av Fridtjof Nansen</h2>
                <p class="content-text mb-3">
                    F&oslash;lgende er sakset fra ukjent kilde. Ikke tvil om at Staven aktivt bidrar til
                    at Nansens &oslash;nske om skil&oslash;pingen &laquo;utvikles og trives s&aring; lenge
                    det finnes menn&raquo; ... &laquo;i norske daler&raquo; realiseres p&aring; en verdig m&aring;te.
                </p>
                <div class="gallery-grid cols-1 gallery-grid--top">
                    <?php foreach ($nansenItems as $img): ?>
                        <div class="gallery-item" style="aspect-ratio:auto; max-width:500px;"
                             data-bs-toggle="modal" data-bs-target="#lightboxModal"
                             data-img="<?= assetUrl('images/' . e($img['file'])) ?>"
                             data-caption="<?= e($img['caption']) ?>">
                            <img src="<?= assetUrl('images/' . e($img['file'])) ?>"
                                 alt="<?= e($img['caption']) ?>" class="img-fluid rounded"
                                 style="width:100%; height:auto; object-fit:unset;">
                            <div class="gallery-caption">Klikk for &aring; forstørre</div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (canManageGallery()): ?>
                    <div class="mt-3">
                        <button class="btn-outline-gold btn-add-gallery"
                                data-page="rarities" data-grid="nansen"
                                data-gridname="Nansen-utklipp">+ Legg til bilde</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right column: Ord til ettertanke -->
            <div class="col-lg-5 d-flex flex-column justify-content-end">
                <h2 class="section-title">Ord til ettertanke</h2>
                <p class="content-text"><em>Kanskje nye treningsformer sl&aring;r de gamle, vedtatte???</em></p>
                <div style="background:rgba(94,92,153,.26); padding:1.5rem; border-radius:.25rem;">
                    <p class="content-text" style="font-size:1.05rem;">
                        A herd of buffalo can only move as fast as the slowest buffalo.
                        And when the herd is hunted, it is the slowest and weakest ones
                        at the back that are killed first. This natural selection is good
                        for the herd as a whole, because the general speed and health of
                        the whole group keeps improving by the regular killing of the
                        weakest members.
                    </p>
                    <p class="content-text" style="font-size:1.05rem;">
                        In much the same way, the human brain can only operate as fast as
                        the slowest brain cells. Excessive intake of alcohol, as we know,
                        kills brain cells. But naturally, it attacks the slowest and weakest
                        brain cells first.
                    </p>
                    <p class="content-text" style="font-size:1.05rem; margin-bottom:0;">
                        In this way, regular consumption of beer eliminates the weaker brain
                        cells, making the brain a faster and more efficient machine.
                        That&rsquo;s why you always feel smarter after a few beers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Videos -->
<section class="content-section" id="videos">
    <div class="container">
        <div class="video-section">
            <h4 class="section-title text-center">Andre videosnutter</h4>
            <hr style="border-color:var(--gold); width:60%; margin:0 auto 2rem; opacity:.4;">

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="video-card">
                        <h5>Effekten av H-H-H</h5>
                        <p>
                            Sp&oslash;rsm&aring;let melder seg &oslash;yeblikkelig n&aring;r en ser denne
                            videosnutten: Hvor vidtfavnende er ikke Stavens innvirkning p&aring; skisporten,
                            &ndash; og treningsopplegg?
                        </p>
                        <video controls preload="metadata">
                            <source src="<?= assetUrl('videos/Staven-internasjonalt.mp4') ?>" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="video-card">
                        <h5>En &laquo;avart&raquo; av H-H-H?</h5>
                        <p>
                            Denne videoen beviser at det gror i norsk hoppsport. Mengden av hoppere og
                            lengdene de oppn&aring;r er greie. Men h&oslash;yden, da mann?????
                        </p>
                        <video controls preload="metadata">
                            <source src="<?= assetUrl('videos/5-hoppere-i-Kollen.mp4') ?>" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/gallery-modal.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
