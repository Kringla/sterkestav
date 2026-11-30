<?php
/**
 * Pillars – Foreningens pilarer (Loven, sangen, prosedyrer, referater og slikt)
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/documents.php';
requireLogin();

define('PAGE_TITLE', 'Foreningens pilarer');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

// First law carousel images
$lawScans = [
    'Stavens-lover-1920-I-2.jpg',
    'Stavens-lover-1920-II.jpg',
    'Stavens-lover-1920-III.jpg',
    'Stavens-lover-1920-IV.jpg',
    'Stavens-lover-1920-V.jpg',
    'Stavens-lover-1920-VI.jpg',
    'Stavens-lover-1920-VII.jpg',
];
?>

<div class="page-header">
    <h1>Loven, sangen, prosedyrer, referater og slikt</h1>
    <p class="hero-subtitle">Gjeldende, historiske, oppdaterte &ndash; nesten alltid!</p>
    <p class="hero-text" style="color:#DCE22A;">Rull nedover for &aring; se alt!</p>
</div>

<!-- Section 1: Viktige bestemmelser og prosedyrer -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Viktige bestemmelser og prosedyrer</h4>
        <p class="content-text text-center mb-4">
            Velg et emnefelt under. N&aring;r emnet &aring;pner seg kan du &aring;pne og ev. laste ned det dokumentet du m&aring;tte &oslash;nske.
        </p>

        <div class="accordion content-accordion" id="rulesAccordion">
            <!-- Loven -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#laws">
                        Loven
                    </button>
                </h2>
                <div id="laws" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                    <div class="accordion-body">
                        <p>Gjeldende lover (2014) og eldre versjoner:</p>
                        <ul>
                            <?= documentListItems('lover') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Prosedyre ved opptak -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#procedures">
                        Prosedyre og formaninger ved opptak
                    </button>
                </h2>
                <div id="procedures" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                    <div class="accordion-body">
                        <p><strong>Enkelt opptak:</strong></p>
                        <ul>
                            <?= documentListItems('opptak-enkelt') ?>
                        </ul>
                        <p><strong>Flere samtidige opptak:</strong></p>
                        <ul>
                            <?= documentListItems('opptak-flere') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Suppe oppskrift -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#soup">
                        Suppe oppskrift
                    </button>
                </h2>
                <div id="soup" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                    <div class="accordion-body">
                        <p>Oppskriften p&aring; den ber&oslash;mte suppen som serveres ved Skifestivalen:</p>
                        <ul>
                            <?= documentListItems('suppe') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sangen om Staven -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#song">
                        Sangen om Staven
                    </button>
                </h2>
                <div id="song" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                    <div class="accordion-body">
                        <p>&laquo;Sangen om Staven&raquo; skrevet av Arthur Winje:</p>
                        <ul>
                            <?= documentListItems('sang') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Pokalene -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trophies">
                        Pokalene
                    </button>
                </h2>
                <div id="trophies" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                    <div class="accordion-body">
                        <p>Pokaler som deles ut under hver Skifestival:</p>
                        <ul>
                            <?= documentListItems('pokaler') ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Årsmeldinger og referater -->
<section class="content-section">
    <div class="container">
        <div class="text-center mb-4">
            <img src="<?= assetUrl('images/SkiF2009-4.jpg') ?>" alt="Skifestival 2009"
                 class="img-fluid rounded" style="max-width:400px;">
        </div>

        <h4 class="section-title text-center">
            &Aring;rsmeldinger og referater
        </h4>

        <div class="accordion content-accordion" id="reportsAccordion">
            <!-- Årsmeldinger -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#annualReports">
                        &Aring;rsmeldinger
                    </button>
                </h2>
                <div id="annualReports" class="accordion-collapse collapse" data-bs-parent="#reportsAccordion">
                    <div class="accordion-body">
                        <ul>
                            <li>2023&ndash;2024 og 2024&ndash;2025: <em>Kommer kanskje&hellip;</em></li>
                            <?= documentListItems('arsmelding') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Referater fra Admiralforsamlinger -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#admiralMinutes">
                        Referater fra Admiralforsamlinger
                    </button>
                </h2>
                <div id="admiralMinutes" class="accordion-collapse collapse" data-bs-parent="#reportsAccordion">
                    <div class="accordion-body">
                        <ul>
                            <?= documentListItems('ref-admiralforsamling') ?>
                            <li>&mdash;</li>
                            <?= documentListItems('ref-historisk') ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Referater fra Skifestivaler -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#skiMinutes">
                        Referater fra Skifestivaler
                    </button>
                </h2>
                <div id="skiMinutes" class="accordion-collapse collapse" data-bs-parent="#reportsAccordion">
                    <div class="accordion-body">
                        <ul>
                            <?= documentListItems('ref-skifestival') ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Den første loven (carousel) -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title text-center">Den f&oslash;rste loven</h4>

        <div id="lawsCarousel" class="carousel slide content-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($lawScans as $i => $file): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <img src="<?= assetUrl('images/' . $file) ?>" class="d-block mx-auto"
                             alt="Stavens lover 1920 - side <?= $i + 1 ?>" loading="lazy"
                             style="max-height:700px;">
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#lawsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#lawsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
