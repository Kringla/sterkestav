<?php
/**
 * Landing page – public front page
 * Layout matches the original WordPress/Elementor design.
 */
require_once __DIR__ . '/includes/auth.php';

define('PAGE_TITLE', 'Hjem');
define('LANDING_PAGE', true);
define('BODY_CLASS', 'landing-page');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Entire landing page wrapped in sky background -->
<div class="landing-bg">

    <!-- Hero: Banner image + tagline -->
    <section class="hero-landing">
        <div class="container text-center">
            <img src="<?= assetUrl('images/banner-staven.jpg') ?>"
                 alt="Skiforeningen Den Sterke Stav &ndash; Stiftet 8. februar 1915 i Christiania"
                 class="banner-img img-fluid">
            <p class="tagline">TRADISJONSRIK SPORTSUT&Oslash;VELSE UTF&Oslash;RT AV MUNTRE SPORTSENTUSIASTER</p>
        </div>
    </section>

    <!-- Splash: Quote + photo + flag -->
    <section class="splash-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="<?= assetUrl('images/SkiF2014-071-scaled.jpg') ?>"
                         alt="Foreningens flagg vaier"
                         class="img-fluid rounded shadow" style="max-height:400px;">
                    <small class="d-block mt-2" style="color:rgba(0,0,80,.8); text-shadow:1px 1px 2px rgba(255,255,255,.5);">
                        Stavens H-H-H flagget vaier
                    </small>
                </div>
                <div class="col-md-6">
                    <blockquote class="splash-quote">
                        <p>
                            &laquo;Denne foreningen driver ikke skisporten slik som andre.<br>
                            Denne har satt verdien av godt hum&oslash;r h&oslash;yere enn det andre
                            setter verdien av max pulsen.&raquo;
                        </p>
                        <cite>&mdash; Ukjent journalist, kjent for sin innsikt i idrettsverdenen</cite>
                    </blockquote>
                </div>
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <img src="<?= assetUrl('images/skifestival-2009.jpg') ?>"
                         alt="Staven oppstilt ved start"
                         class="splash-photo rounded shadow">
                    <small class="d-block mt-2" style="color:rgba(0,0,80,.8); text-shadow:1px 1px 2px rgba(255,255,255,.5);">
                        Staven &ndash; oppstilt ved start ved 'Lokalet' i Sørkedalen. H-H-H flagget vaier i bakgrunnen
                    </small>
                </div>

            </div>
        </div>
    </section>

    <!-- Om oss -->
    <section class="section-sky" id="om-oss">
        <div class="container">
            <h2 class="text-center om-oss-heading">Om oss</h2>
            <hr class="om-oss-rule">

            <div class="row">
                <!-- Main content column -->
                <div class="col-lg-5">
                    <p class="fw-bold" style="color:var(--navy); text-shadow:none;">
                        Foreningens medlemmer best&aring;r av sj&oslash;folk, forhenv&aelig;rende sj&oslash;folk
                        og skipsfartsinteresserte skientusiaster. Fra lovene kan en lese at
                    </p>
                    <ul class="om-oss-list">
                        <li>Form&aring;let er &aring; arbeide for medlemmenes legemlige utvikling og fremme av kameratskap.</li>
                        <li>Inntredelsesalder ikke skal v&aelig;re under 35 &aring;r.</li>
                        <li>
                            Foreningens merke er en skistav med h&aring;ndrem og trinse, og med tre
                            bl&aring; &laquo;H&raquo;-er p&aring; tvers av stavens lengderetning, mellom
                            h&aring;ndrem og trinse. Disse &laquo;H&raquo;-ene symboliserer foreningens
                            ideal; &laquo;Han Hopper H&oslash;yest&raquo;.
                        </li>
                    </ul>

                    <p class="fw-bold mt-4" style="color:var(--navy); text-shadow:none;">Om tilblivelsen er f&oslash;lgende sakset fra protokollene:</p>

                    <blockquote class="protocol-quote">
                        <p>
                            &laquo;Den 8. februar 1915 m&oslash;ttes en del entusiastiske skil&oslash;pere, og etter
                            en del idrettsbetonet diskusjon enedes man om &aring; stifte en skiforening, som vesentlig
                            skulde best&aring; av &lsquo;seaminded&rsquo; l&oslash;pere, eller som p&aring; en eller
                            annen m&aring;te sto disses interesser n&aelig;r. &hellip; og foreningen fikk navnet
                            &lsquo;Skiforeningen Den Sterke Stav&rsquo;.
                        </p>
                        <p>
                            &hellip;Den 12. nov 1920 kl 11 ble, med skriftlig tillatelse fra Oslo Formandskap,
                            v&aring;rt emblem &lsquo;Den Sterke Stav&rsquo; opphengt i Storstua p&aring; Frognerseteren,
                            p&aring; &oslash;stre vegg.&raquo;
                        </p>
                    </blockquote>
                </div>

                <!-- Right column: Museum plaque -->
                <div class="col-lg-7 text-center mt-4 mt-lg-0">
                    <img src="<?= assetUrl('images/museum-plaque.jpg') ?>"
                         alt="DEN STERKE STAV &ndash; Tekst fra Skimuseet"
                         class="museum-plaque img-fluid rounded shadow">
                    <small class="d-block mt-2" style="color:var(--navy); text-shadow:none;">
                        Denne &laquo;plakaten&raquo; (fra 2000) henger p&aring; Skimuseet.
                    </small>
                </div>
            </div>
        </div>
    </section>

    <!-- Body text section -->
    <section class="section-sky">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <p>
                        Denne hjemmesiden gj&oslash;r &laquo;saker og ting&raquo; av foreningsmessig art
                        tilgjengelig for alle medl&oslash;perne i elektronisk form. Denne navnkunnige
                        foreningens hjemmeside vil selvf&oslash;lgelig ogs&aring; v&aelig;re av stor interesse
                        for den &oslash;vrige skig&aring;ende almuen i Norge, uansett foreningsmessig tilknytning.
                    </p>
                    <p>
                        For at hjemmesiden skal gi et s&aelig;rlig tiltalende inntrykk av skiforeningen,
                        har en valgt &aring; beskrive en del historiske &laquo;spesielle&raquo; tildragelser f&oslash;r,
                        under og etter v&aring;re m&oslash;ter og arrangementer p&aring; medlemmenes sider &ndash;
                        og kun der! Av samme grunn er det helt bevisst at bilder og andre inntrykkskapende
                        beskrivelser fra gjennomf&oslash;ringen av v&aring;re medl&oslash;peres alleh&aring;nde
                        treningsleirer og -opplegg kun beskrives der.
                    </p>
                    <p>
                        Likevel vil bilder fra v&aring;re mange og s&aelig;rdeles vakre og glitrende
                        arrangementer etter hvert bli presentert i en eller annen form p&aring; de
                        &lsquo;&aring;pne&rsquo; sidene.
                    </p>
                    <?php if (!isLoggedIn()): ?>
                        <div class="text-center mt-4">
                            <a href="<?= baseUrl('login.php') ?>" class="btn btn-gold btn-lg">Logg inn</a>
                        </div>
                    <?php else: ?>
                        <div class="text-center mt-4">
                            <a href="<?= baseUrl('pages/dashboard.php') ?>" class="btn btn-gold btn-lg">G&aring; til nyheter</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

</div><!-- /.landing-bg -->

<!-- Contact -->
<section class="section-contact" id="kontakt">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center mb-4 mb-lg-0">
                <img src="<?= assetUrl('images/bordflagg.jpg') ?>"
                     alt="Stavens bordflagg"
                     class="img-fluid rounded shadow" style="max-height:400px;">
            </div>
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h2 class="section-heading mb-3">Kontakt oss</h2>
                <ul class="list-unstyled contact-list">
                    <li><strong>Den Sterke Stav</strong></li>
                    <li>c/o H. Dehn, Tanumveien 166, 1339 V&oslash;yenenga</li>
                    <li>Klubblokale: S&oslash;rkedalen IF&rsquo;s &laquo;Lokalet&raquo;, S&oslash;rkedalsveien 1064, Oslo</li>
                    <li>Org nr 994 831 666</li>
                    <li>
                        <strong>E-post:</strong>
                        <a href="mailto:post@sterkestav.no">post@sterkestav.no</a>
                    </li>
                    <li>
                        <strong>Bankkonto:</strong> 9100.54.63667
                    </li>
                </ul>
            </div>
            <div class="col-lg-4">
                <div class="ratio ratio-4x3 rounded overflow-hidden shadow">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1999.5!2d10.6277!3d59.9737!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46416e2e3b8c9b5f%3A0x7f5e1e7e8b5c5e1a!2sS%C3%B8rkedalsveien+1064%2C+0758+Oslo!5e0!3m2!1sno!2sno!4v1"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Back to top button -->
<a href="#" class="back-to-top" id="backToTop" title="Til toppen">&uarr; Til toppen</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
