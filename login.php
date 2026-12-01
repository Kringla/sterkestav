<?php
/**
 * Login page – email + password authentication
 */
require_once __DIR__ . '/includes/auth.php';

// Handle form submission (only if not already logged in)
if (!isLoggedIn() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $token    = $_POST['csrf_token'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (!verifyCsrf($token)) {
        setFlash('error', 'Ugyldig forespørsel. Vennligst prøv igjen.');
    } elseif ($username === '' || $password === '') {
        setFlash('error', 'Fyll inn både brukernavn og passord.');
    } elseif (login($username, $password, $remember)) {
        // "Tilbake" does not fit a first login, where the password must be changed
        setFlash('success', mustChangePassword() ? 'Velkommen!' : 'Velkommen tilbake!');
        redirect('pages/dashboard.php');
    } else {
        setFlash('error', 'Ugyldig brukernavn eller passord.');
    }
}

define('PAGE_TITLE', 'Logg inn');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/includes/header.php';
?>

<!-- 2. Banner with video -->
<section class="login-banner">
    <video class="login-banner-video" autoplay muted loop playsinline
           poster="<?= assetUrl('images/skitracks.jpg') ?>">
        <source src="<?= assetUrl('videos/snodekt-skog.mp4') ?>" type="video/mp4">
    </video>
    <div class="login-banner-overlay"></div>
    <div class="login-banner-content">
        <h1>Innlogging</h1>
        <h5>GIR ADGANG TIL MEDLØPERNES SIDER</h5>
    </div>
</section>

<!-- 3. Password hint -->
<section class="login-hint-section">
    <div class="container">
        <p class="login-hint">
            Har du ikke valgt eget passord, består passordet av fornavnet ditt (det første, og før ev.
            bindestrek) med små bokstaver, direkte etterfulgt av fødselsdatoen din (i format ddmmyyyy), f.eks. <span class="hint-example">elias23121967</span>.
            Blir du bedt om det når du logger inn, må du velge ditt eget passord før du kan gå videre.
            Når innlogget kan du når som helstbytte passord under <strong>Bytt passord</strong> i menyen.
            Har du glemt passordet ditt, kan du kontakte <a href="mailto:webmaster@sterkestav.no">webmaster@sterkestav.no</a>.
        </p>
    </div>
</section>

<!-- 4. Login form with splash image -->
<section class="login-splash-section">
    <div class="container">
        <div class="row align-items-stretch g-0">
            <!-- Left: image (4/12) -->
            <div class="col-lg-4 d-none d-lg-block">
                <img src="<?= assetUrl('images/staverkollen.jpg') ?>" alt="Staver i kollen"
                     class="login-splash-img">
            </div>
            <!-- Right: form (8/12) -->
            <div class="col-lg-8">
                <div class="card-panel login-form-panel">
                    <?php if (isLoggedIn()): ?>
                        <div class="text-center py-4">
                            <h2>Du er allerede innlogget</h2>
                            <p>Du er logget inn som <strong><?= e($_SESSION['display_name'] ?? '') ?></strong>.</p>
                            <a href="<?= baseUrl('pages/dashboard.php') ?>" class="btn btn-gold">Gå til medløpernes sider</a>
                        </div>
                    <?php else: ?>
                        <form method="post" action="<?= baseUrl('login.php') ?>">
                            <?= csrfField() ?>

                            <div class="mb-3">
                                <label for="username" class="form-label">Bruker</label>
                                <input type="text" class="form-control" id="username" name="username"
                                       placeholder="Bruker"
                                       value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Passord</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                           placeholder="Passord" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                            aria-label="Vis/skjul passord">
                                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                             fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173
                                                     8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8
                                                     3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1
                                                     14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465
                                                     1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12
                                                     0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5
                                                     8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    Husk meg (om du kan &hellip;)
                                </label>
                            </div>

                            <button type="submit" class="btn btn-gold w-100">Logg inn</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
    const pw = document.getElementById('password');
    const isHidden = pw.type === 'password';
    pw.type = isHidden ? 'text' : 'password';
    this.setAttribute('aria-label', isHidden ? 'Skjul passord' : 'Vis passord');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
