<?php
/**
 * Events – Fremtidig arrangement
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'Fremtidig arrangement');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Kommende arrangementer</h1>
</div>

<!-- Content -->
<section class="content-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h4 class="section-title" style="color:#D62927; font-size:1.5rem; text-align:center;">Skifestivalen 2025</h4>

                <div class="content-text" style="font-size:1.1rem; line-height:1.8;">
                    <p>
                        Gled dere, alle medl&oslash;pere, sesongens Skifestival vil finne sted!!
                        At det blir p&aring; Lokalet i S&oslash;rkedalen er sikkert. At det blir i 2026
                        er ogs&aring; sikkert. Det er ogs&aring; sikkert at Byssegutt (og &aelig;resmedlem)
                        Ragnar vil fremskaffe, en glitrende &laquo;Seksa&raquo; etter forhandlingene!
                    </p>
                    <p>
                        Opplysninger om dato og slikt kommer n&aring;r det (mer eller mindre) &aelig;rede
                        Presidentskap kommer til hektene etter admiralforsamlingen!
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
