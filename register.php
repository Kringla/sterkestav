<?php
ob_start(); // Buffer output so redirect headers always work
/**
 * Registrer første administrator
 *
 * Tilgjengelig kun når ingen rad med admin = 1 finnes i brukere-tabellen.
 */
require_once __DIR__ . '/includes/auth.php';

// Redirect til login hvis det allerede finnes en admin
$pdo   = getDbConnection();
$count = (int) $pdo->query('SELECT COUNT(*) FROM brukere WHERE admin = 1')->fetchColumn();

if ($count > 0) {
    ob_end_clean();
    redirect('login.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token          = $_POST['csrf_token'] ?? '';
    $bruker         = trim($_POST['bruker'] ?? '');        // innloggingsnavn → bruker-kolonnen
    $brukernavn     = trim($_POST['brukernavn'] ?? '');    // fullt navn → brukernavn-kolonnen
    $passord        = $_POST['passord'] ?? '';
    $passordBekreft = $_POST['passord_bekreft'] ?? '';

    if (!verifyCsrf($token)) {
        $error = 'Ugyldig forespørsel. Vennligst prøv igjen.';
    } elseif ($bruker === '') {
        $error = 'Bruker er påkrevd.';
    } elseif ($passord === '') {
        $error = 'Passord er påkrevd.';
    } elseif (strlen($passord) < 8) {
        $error = 'Passordet må være minst 8 tegn.';
    } elseif ($passord !== $passordBekreft) {
        $error = 'Passordene stemmer ikke overens.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO brukere (bruker, brukernavn, passord, admin, IsActive, filbane)
             VALUES (?, ?, ?, 1, 1, \'\')'
        );
        $stmt->execute([
            $bruker,
            $brukernavn !== '' ? $brukernavn : $bruker,
            password_hash($passord, PASSWORD_BCRYPT),
        ]);

        setFlash('success', 'Administratorkonto opprettet. Du kan nå logge inn.');
        ob_end_clean();
        redirect('login.php');
    }
}

define('PAGE_TITLE', 'Opprett administrator');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/includes/header.php';
?>

<section class="login-banner">
    <video class="login-banner-video" autoplay muted loop playsinline
           poster="<?= assetUrl('images/skitracks.jpg') ?>">
        <source src="<?= assetUrl('videos/snodekt-skog.mp4') ?>" type="video/mp4">
    </video>
    <div class="login-banner-overlay"></div>
    <div class="login-banner-content">
        <h1>Opprett administrator</h1>
        <h5>FØRSTE GANGS OPPSETT</h5>
    </div>
</section>

<section class="login-splash-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card-panel login-form-panel">
                    <p class="mb-4 text-muted">
                        Ingen administratorkonto er registrert. Opprett en konto for å komme i gang.
                    </p>

                    <?php if ($error !== null): ?>
                        <div class="alert alert-danger mb-3"><?= e($error) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= baseUrl('register.php') ?>">
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="bruker" class="form-label">Bruker *</label>
                            <input type="text" class="form-control" id="bruker" name="bruker"
                                   value="<?= e($_POST['bruker'] ?? '') ?>"
                                   placeholder="Brukes ved innlogging"
                                   required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="brukernavn" class="form-label">Fullt navn</label>
                            <input type="text" class="form-control" id="brukernavn" name="brukernavn"
                                   value="<?= e($_POST['brukernavn'] ?? '') ?>"
                                   placeholder="Visningsnavn (valgfritt)">
                        </div>

                        <div class="mb-3">
                            <label for="passord" class="form-label">Passord *</label>
                            <input type="password" class="form-control" id="passord" name="passord"
                                   placeholder="Minst 8 tegn" required>
                        </div>

                        <div class="mb-3">
                            <label for="passord_bekreft" class="form-label">Bekreft passord *</label>
                            <input type="password" class="form-control" id="passord_bekreft" name="passord_bekreft"
                                   placeholder="Gjenta passordet" required>
                        </div>

                        <button type="submit" class="btn btn-gold w-100">Opprett administratorkonto</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
