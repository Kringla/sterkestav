<?php
/**
 * Overview – Oversikter
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/documents.php';
requireLogin();

define('PAGE_TITLE', 'Oversikter');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header" id="Topp">
    <h1>Oversikter</h1>
    <p class="hero-subtitle">P&aring; denne siden finner du oversikter</p>
    <p class="hero-text">Rull ned eller bruk menyen (under)</p>
</div>

<!-- Anchor navigation -->
<section class="content-section" id="Pokaler">
    <div class="container">
        <nav class="anchor-nav">
            <a href="#Pokaler">Pokalvinnerne</a>
            <a href="#Taler">Talere</a>
            <a href="#Presidenter">Presidentskap</a>
            <a href="#Tidligere">Tidligere medlemmer</a>
        </nav>

        <!-- Pokalvinnerne -->
        <h4 class="section-title text-center">Pokalvinnerne</h4>
    </div>
    <iframe class="pdf-viewer" src="<?= documentUrl('pokalvinnere') ?>"
            style="height:850px;" title="Pokalvinnerne"></iframe>
</section>

<!-- Talere -->
<section class="content-section" id="Taler">
    <div class="container">
        <a href="#Topp" class="btn-back-top">&uarr; Tilbake</a>
        <h4 class="section-title text-center">Talere</h4>
    </div>
    <div class="pdf-landscape-container">
        <iframe class="pdf-landscape" src="<?= documentUrl('talerliste') ?>"
                title="Talere"></iframe>
    </div>
</section>

<!-- Presidentskap -->
<section class="content-section" id="Presidenter">
    <div class="container">
        <a href="#Topp" class="btn-back-top">&uarr; Tilbake</a>
        <h4 class="section-title text-center">Presidentskap gjennom tidene</h4>
    </div>
    <iframe class="pdf-viewer" src="<?= documentUrl('presidentskap-historikk') ?>"
            style="height:850px;" title="Presidentskap gjennom tidene"></iframe>
</section>

<!-- Tidligere medlemmer -->
<section class="content-section" id="Tidligere">
    <div class="container">
        <a href="#Topp" class="btn-back-top">&uarr; Tilbake</a>
        <h4 class="section-title text-center">Tidligere medlemmer</h4>
    </div>
    <iframe class="pdf-viewer" src="<?= documentUrl('medlopere-tidligere') ?>"
            style="height:850px;" title="Tidligere medlemmer"></iframe>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
