<?php
/**
 * Change password. Also the forced change at first login: users with
 * brukere.bytt_passord = 1 are sent here, from this site and from mgmt.
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

const MIN_PASSWORD_LENGTH = 8;

$forced = mustChangePassword();
$error  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $pdo  = getDbConnection();
    $stmt = $pdo->prepare('SELECT passord FROM brukere WHERE ID = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $hash = (string) $stmt->fetchColumn();

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Ugyldig forespørsel. Vennligst prøv igjen.';
    } elseif (!password_verify($current, $hash)) {
        $error = 'Nåværende passord er feil.';
    } elseif (mb_strlen($new) < MIN_PASSWORD_LENGTH) {
        $error = 'Det nye passordet må ha minst ' . MIN_PASSWORD_LENGTH . ' tegn.';
    } elseif (mb_strtolower($new) === mb_strtolower($current)) {
        $error = 'Det nye passordet må være et annet enn det du har nå.';
    } elseif ($new !== $confirm) {
        $error = 'Passordene stemmer ikke overens.';
    } else {
        // Clearing remember_token ends "remember me" in mgmt for the old password
        $stmt = $pdo->prepare(
            'UPDATE brukere SET passord = ?, bytt_passord = 0, remember_token = NULL WHERE ID = ?'
        );
        $stmt->execute([password_hash($new, PASSWORD_BCRYPT), $_SESSION['user_id']]);
        $_SESSION['must_change_password'] = false;

        setFlash('success', 'Passordet er endret.');
        redirect('pages/dashboard.php');
    }
}

define('PAGE_TITLE', 'Bytt passord');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Bytt passord</h1>
</div>

<div class="content-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card-panel">
                    <?php if ($forced): ?>
                        <div class="alert alert-warning">
                            Du må velge ditt eget passord før du kan gå videre.
                        </div>
                    <?php endif; ?>
                    <?php if ($error !== null): ?>
                        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= baseUrl('pages/change-password.php') ?>">
                        <?= csrfField() ?>
                        <!-- Lets password managers save the new password on the right account -->
                        <input type="text" class="d-none" autocomplete="username" readonly
                               value="<?= e($_SESSION['user_name'] ?? '') ?>">

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Nåværende passord</label>
                            <input type="password" class="form-control" id="current_password"
                                   name="current_password" autocomplete="current-password" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nytt passord</label>
                            <input type="password" class="form-control" id="new_password"
                                   name="new_password" autocomplete="new-password"
                                   minlength="<?= MIN_PASSWORD_LENGTH ?>" required>
                            <div class="form-text">
                                Minst <?= MIN_PASSWORD_LENGTH ?> tegn. Ikke bruk navn eller fødselsdato.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Bekreft nytt passord</label>
                            <input type="password" class="form-control" id="confirm_password"
                                   name="confirm_password" autocomplete="new-password"
                                   minlength="<?= MIN_PASSWORD_LENGTH ?>" required>
                        </div>

                        <button type="submit" class="btn btn-gold w-100">Lagre nytt passord</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
