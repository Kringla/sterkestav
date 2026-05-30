<?php
/**
 * Pillars – Foreningens pilarer (Loven, sangen, prosedyrer, referater og slikt)
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'Foreningens pilarer');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

// Helper to build a document link
function docLink(string $file, string $label): string {
    $url = assetUrl('documents/' . $file);
    return '<a href="' . $url . '" target="_blank">' . $label . ' &rarr;</a>';
}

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
                            <li><?= docLink('SSS-lover-20141021.pdf', 'Gjeldende lover (2014)') ?></li>
                            <li><?= docLink('Den-Staerke-Stavs-Love-10041920.pdf', 'Opprinnelige lover (1920)') ?></li>
                            <li><?= docLink('Den-Staerke-Stavs-Love-13021923.pdf', 'Lover 1923') ?></li>
                            <li><?= docLink('Den-Sterke-stavs-lover1932.pdf', 'Lover 1932') ?></li>
                            <li><?= docLink('Den-Sterke-Stavs-lover-2006.pdf', 'Lover 2006') ?></li>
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
                            <li><?= docLink('Prosedyre-ved-enkelt-opptak-20151026.pdf', 'Prosedyre ved enkelt opptak') ?></li>
                            <li><?= docLink('Formaninger-Enkeltperson-v0.pdf', 'Formaninger &ndash; enkeltperson') ?></li>
                        </ul>
                        <p><strong>Flere samtidige opptak:</strong></p>
                        <ul>
                            <li><?= docLink('Prosedyre-ved-flere-samtidige-opptak-V0-20151026.pdf', 'Prosedyre ved flere samtidige opptak') ?></li>
                            <li><?= docLink('Formaninger-Flere-personer-v0.pdf', 'Formaninger &ndash; flere personer') ?></li>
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
                            <li><?= docLink('Oppskrift-pa-suppe.pdf', 'Oppskrift p&aring; suppe') ?></li>
                            <li><?= docLink('Suppestyrke-1.xlsx', 'Doseringsveiledning (Excel)') ?></li>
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
                            <li><?= docLink('Sangen-med-logo.doc', 'Sangen om Staven (Word)') ?></li>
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
                            <li><?= docLink('Var-navnkunnige-skiforening-deler-ut-tre-pokaler-under-hver-skifestival.pdf', 'Om pokalene') ?></li>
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
                            <li>2023&ndash;2024: <em>Kommer&hellip;</em></li>
                            <li><?= docLink('Arsmelding-2022_23.pdf', '&Aring;rsmelding 2022&ndash;2023') ?></li>
                            <li><?= docLink('Arsberetning-2022.pdf', '&Aring;rsberetning 2022') ?></li>
                            <li><?= docLink('Arsberetning-2021.pdf', '&Aring;rsberetning 2021') ?></li>
                            <li><?= docLink('Arsmelding-20182019.pdf', '&Aring;rsmelding 2018&ndash;2019') ?></li>
                            <li><?= docLink('Arsmelding-20172018.pdf', '&Aring;rsmelding 2017&ndash;2018') ?></li>
                            <li><?= docLink('Arsmelding-20162017-1.pdf', '&Aring;rsmelding 2016&ndash;2017') ?></li>
                            <li><?= docLink('Arsmelding-20152016-1.pdf', '&Aring;rsmelding 2015&ndash;2016') ?></li>
                            <li><?= docLink('Arsmelding-20142015-1.pdf', '&Aring;rsmelding 2014&ndash;2015') ?></li>
                            <li><?= docLink('Arsmelding-20132014-1.pdf', '&Aring;rsmelding 2013&ndash;2014') ?></li>
                            <li><?= docLink('Arsmelding-20122013-1.pdf', '&Aring;rsmelding 2012&ndash;2013') ?></li>
                            <li><?= docLink('Arsmelding-2011_12.pdf', '&Aring;rsmelding 2011&ndash;2012') ?></li>
                            <li><?= docLink('Arsmelding-2010_11.pdf', '&Aring;rsmelding 2010&ndash;2011') ?></li>
                            <li><?= docLink('Arsmelding-2009_10.pdf', '&Aring;rsmelding 2009&ndash;2010') ?></li>
                            <li><?= docLink('Arsmelding-2008_09.pdf', '&Aring;rsmelding 2008&ndash;2009') ?></li>
                            <li><?= docLink('Arsmelding-2007_08.pdf', '&Aring;rsmelding 2007&ndash;2008') ?></li>
                            <li><?= docLink('Arsmelding-20052006-1.pdf', '&Aring;rsmelding 2005&ndash;2006') ?></li>
                            <li><?= docLink('Arsmelding-20042005-1.pdf', '&Aring;rsmelding 2004&ndash;2005') ?></li>
                            <li><?= docLink('Arsmelding-20022003-1.pdf', '&Aring;rsmelding 2002&ndash;2003') ?></li>
                            <li><?= docLink('Arsmelding-2001_02.docx', '&Aring;rsmelding 2001&ndash;2002 (Word)') ?></li>
                            <li><?= docLink('Arsmelding-2000_01.pdf', '&Aring;rsmelding 2000&ndash;2001') ?></li>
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
                            <li><?= docLink('RefAdmFors2025.pdf', 'Admiralforsamling 2025') ?></li>
                            <li><?= docLink('RefAdmFors2023.pdf', 'Admiralforsamling 2023') ?></li>
                            <li><?= docLink('Protokoll-AdmFors-2019.pdf', 'Admiralforsamling 2019') ?></li>
                            <li><?= docLink('RefAdmFors2018.pdf', 'Admiralforsamling 2018') ?></li>
                            <li><?= docLink('RefAdmFors2017.pdf', 'Admiralforsamling 2017') ?></li>
                            <li><?= docLink('RefAdmFors2016.pdf', 'Admiralforsamling 2016') ?></li>
                            <li><?= docLink('RefAdmFors2015.pdf', 'Admiralforsamling 2015') ?></li>
                            <li><?= docLink('RefAdmFors2014.pdf', 'Admiralforsamling 2014') ?></li>
                            <li><?= docLink('RefAdmFors2013.pdf', 'Admiralforsamling 2013') ?></li>
                            <li><?= docLink('RefAdmFors2012.pdf', 'Admiralforsamling 2012') ?></li>
                            <li><?= docLink('RefAdmFors2011.pdf', 'Admiralforsamling 2011') ?></li>
                            <li><?= docLink('RefAdmFors2010.pdf', 'Admiralforsamling 2010') ?></li>
                            <li><?= docLink('RefAdmFors2009.pdf', 'Admiralforsamling 2009') ?></li>
                            <li><?= docLink('RefAdmFors2007.pdf', 'Admiralforsamling 2007') ?></li>
                            <li><?= docLink('RefAdmFors2006.pdf', 'Admiralforsamling 2006') ?></li>
                            <li><?= docLink('RefAdmFors2004.pdf', 'Admiralforsamling 2004') ?></li>
                            <li><?= docLink('RefAdmFors2003.pdf', 'Admiralforsamling 2003') ?></li>
                            <li><?= docLink('RefAdmFors2002.pdf', 'Admiralforsamling 2002') ?></li>
                            <li><?= docLink('RefAdmFors2001.pdf', 'Admiralforsamling 2001') ?></li>
                            <li><?= docLink('RefAdmFors2000.pdf', 'Admiralforsamling 2000') ?></li>
                            <li>&mdash;</li>
                            <li><?= docLink('Referat-Hostmote-1917_20200303_0001.pdf', 'H&oslash;stm&oslash;te 1917 (historisk)') ?></li>
                            <li><?= docLink('Referat-fra-generalforsamlingen-1922.pdf', 'Generalforsamling 1922 (historisk)') ?></li>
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
                            <li><?= docLink('RefSkifestival2025.pdf', 'Skifestival 2025') ?></li>
                            <li><?= docLink('Referat-Skifestival-2024.pdf', 'Skifestival 2024') ?></li>
                            <li><?= docLink('Referat-fra-Skifestivalen-2022.pdf', 'Skifestival 2022') ?></li>
                            <li><?= docLink('RefSkifestival2018.pdf', 'Skifestival 2018') ?></li>
                            <li><?= docLink('Refskifestival2017.pdf', 'Skifestival 2017') ?></li>
                            <li><?= docLink('Refskifestival-2016.pdf', 'Skifestival 2016') ?></li>
                            <li><?= docLink('RefSkifestival2015.pdf', 'Skifestival 2015') ?></li>
                            <li><?= docLink('RefSkifestival2014.pdf', 'Skifestival 2014') ?></li>
                            <li><?= docLink('RefSkifestival2013.pdf', 'Skifestival 2013') ?></li>
                            <li><?= docLink('RefSkifestival2012.pdf', 'Skifestival 2012') ?></li>
                            <li><?= docLink('RefSkifestival2007.pdf', 'Skifestival 2007') ?></li>
                            <li><?= docLink('RefSkifestival2005.pdf', 'Skifestival 2005') ?></li>
                            <li><?= docLink('RefSkifestival2004.pdf', 'Skifestival 2004') ?></li>
                            <li><?= docLink('Refskifestival2000.pdf', 'Skifestival 2000') ?></li>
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
