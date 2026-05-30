<?php
/**
 * Post submit – propose a news post (title + rich text + optional image)
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $body  = $_POST['body'] ?? '';

    if (!verifyCsrf($token)) {
        setFlash('error', 'Ugyldig forespørsel.');
    } elseif ($title === '') {
        setFlash('error', 'Tittel er påkrevd.');
    } else {
        $imagePath = null;

        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file = $_FILES['image'];

            if (!in_array($file['type'], $allowed, true)) {
                setFlash('error', 'Ugyldig bildeformat. Bruk JPG, PNG, GIF eller WebP.');
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                setFlash('error', 'Bildet er for stort (maks 5 MB).');
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid('post_') . '.' . $ext;
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = $filename;
                }
            }
        }

        if (!getFlash('error')) {
            $user = getCurrentUser();
            $pdo = getDbConnection();
            $stmt = $pdo->prepare('
                INSERT INTO posts (user_id, title, body, image_path, status, created_at, updated_at)
                VALUES (?, ?, ?, ?, "pending", NOW(), NOW())
            ');
            $stmt->execute([$user['id'], $title, $body, $imagePath]);

            // Notify admins and admseks
            $recipients = $pdo->query(
                'SELECT email, brukernavn FROM brukere WHERE (admin = 1 OR admsek = 1) AND IsActive = 1 AND email IS NOT NULL AND email <> ""'
            )->fetchAll();
            if ($recipients) {
                $config   = require __DIR__ . '/../config/config.php';
                $siteUrl  = rtrim($config['base_url'], '/');
                $manageUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . $siteUrl . '/pages/post-manage.php';
                $subject = 'Ny post til godkjenning: ' . $title;
                $body    = "Hei,\n\n{$user['display_name']} har sendt inn en ny post til godkjenning:\n\nTittel: {$title}\n\nGå til godkjenningssiden:\n{$manageUrl}\n\n-- Den Sterke Stav";
                foreach ($recipients as $r) {
                    sendMail($r['email'], $subject, $body);
                }
            }

            setFlash('success', 'Nyhet sendt inn til godkjenning!');
            redirect('pages/dashboard.php');
        }
    }
}

define('PAGE_TITLE', 'Foreslå nyhet');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Foresl&aring; nyhet</h1>
</div>

<div class="content-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-panel">
                    <form method="post" enctype="multipart/form-data">
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="title" class="form-label">Tittel</label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="<?= e($_POST['title'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Innhold</label>
                            <textarea class="form-control" id="body" name="body" rows="10"><?= e($_POST['body'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Bilde (valgfritt, maks 5 MB)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold">Send inn</button>
                            <a href="<?= baseUrl('pages/dashboard.php') ?>" class="btn btn-outline-gold">Avbryt</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
