<?php
/**
 * Shared header: HTML head, Bootstrap 5 CDN, responsive navbar
 */
if (!defined('PAGE_TITLE')) {
    define('PAGE_TITLE', 'Den Sterke Stav');
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(PAGE_TITLE) ?> – Skiforeningen Den Sterke Stav</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('css/style.css') ?>">
    <link rel="icon" href="<?= assetUrl('images/logo.png') ?>" type="image/png">
</head>
<body<?php if (defined('BODY_CLASS')) echo ' class="' . BODY_CLASS . '"'; ?>>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand"<?php if (!mustChangePassword()): ?> href="<?= baseUrl() ?>"<?php endif; ?>>
            <img src="<?= assetUrl('images/logo-trans.png') ?>" alt="Skiforeningen Den Sterke Stav">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <?php if (mustChangePassword()): ?>
                    <!-- Every other page redirects back until the password is changed -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= baseUrl('logout.php') ?>">Logg ut</a>
                    </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?= isActivePage('') || isActivePage('index.php') ? 'active' : '' ?>"
                       href="<?= baseUrl() ?>">Hjem</a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <!-- Logged-in menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= isActivePage('pages/dashboard.php') || isActivePage('pages/events.php') || isActivePage('pages/members.php') || isActivePage('pages/gallery.php') ? 'active' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown">For medl&oslash;perne</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/dashboard.php') ?>">Nyheter</a></li>
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/events.php') ?>">Fremtidig arrangement</a></li>
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/members.php') ?>">Medl&oslash;pere i Staven</a></li>
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/gallery.php') ?>">Medl&oslash;pergalleri</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('pages/pillars.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('pages/pillars.php') ?>">Foreningens pilarer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('pages/overview.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('pages/overview.php') ?>">Oversikter</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= isActivePage('pages/scrapbook.php') || isActivePage('pages/photos-videos.php') || isActivePage('pages/rarities.php') ? 'active' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown">Scrap Book</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/scrapbook.php') ?>">Scrap Book</a></li>
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/photos-videos.php') ?>">Foto og video</a></li>
                            <li><a class="dropdown-item" href="<?= baseUrl('pages/rarities.php') ?>">Andre rariteter</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('pages/faq.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('pages/faq.php') ?>">FAQ</a>
                    </li>
                    <?php if (canManagePosts()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('pages/post-manage.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('pages/post-manage.php') ?>">Godkjenn poster</a>
                    </li>
                    <?php endif; ?>
                    <?php if (hasMgmtAccess()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= mgmtUrl('index.php') ?>">Administrasjon</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('pages/change-password.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('pages/change-password.php') ?>">Bytt passord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= baseUrl('logout.php') ?>">Logg ut</a>
                    </li>
                <?php else: ?>
                    <!-- Public menu -->
                    <li class="nav-item">
                        <a class="nav-link <?= isActivePage('login.php') ? 'active' : '' ?>"
                           href="<?= baseUrl('login.php') ?>">Logg inn</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= baseUrl() ?>#kontakt">Kontakt oss</a>
                    </li>
                <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="flash-container">
    <?= showFlashes() ?>
</div>

<main>
