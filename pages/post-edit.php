<?php
/**
 * Post edit – Admin: edit any post (title, body, image, status)
 */
require_once __DIR__ . '/../includes/auth.php';
requirePostManager();

$pdo    = getDbConnection();
$postId = (int) ($_GET['id'] ?? 0);
$back   = in_array($_GET['back'] ?? '', ['manage', 'dashboard'], true)
            ? $_GET['back'] : 'dashboard';

if ($postId < 1) {
    setFlash('error', 'Ugyldig innlegg.');
    redirect('pages/dashboard.php');
}

$post = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$post->execute([$postId]);
$post = $post->fetch();

if (!$post) {
    setFlash('error', 'Innlegget ble ikke funnet.');
    redirect('pages/dashboard.php');
}

// admsek may only edit their own posts; admin may edit any
if (!isAdmin() && (int) $post['user_id'] !== (int) $_SESSION['user_id']) {
    setFlash('error', 'Du kan bare redigere dine egne innlegg.');
    redirect('pages/dashboard.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token  = $_POST['csrf_token'] ?? '';
    $title  = trim($_POST['title'] ?? '');
    $body   = $_POST['body'] ?? '';
    $status = in_array($_POST['status'] ?? '', ['pending', 'approved', 'rejected'], true)
                ? $_POST['status'] : $post['status'];

    if (!verifyCsrf($token)) {
        setFlash('error', 'Ugyldig forespørsel.');
    } elseif ($title === '') {
        setFlash('error', 'Tittel er påkrevd.');
    } else {
        $imagePath = $post['image_path'];

        // Remove existing image if requested
        if (!empty($_POST['remove_image']) && $imagePath) {
            $fullPath = __DIR__ . '/../uploads/' . $imagePath;
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
            $imagePath = null;
        }

        // Handle new image upload
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file    = $_FILES['image'];

            if (!in_array($file['type'], $allowed, true)) {
                setFlash('error', 'Ugyldig bildeformat. Bruk JPG, PNG, GIF eller WebP.');
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                setFlash('error', 'Bildet er for stort (maks 5 MB).');
            } else {
                // Remove old image before replacing
                if ($imagePath) {
                    $oldPath = __DIR__ . '/../uploads/' . $imagePath;
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $ext       = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename  = uniqid('post_') . '.' . $ext;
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
            $stmt = $pdo->prepare('
                UPDATE posts
                SET title = ?, body = ?, image_path = ?, status = ?, updated_at = NOW()
                WHERE id = ?
            ');
            $stmt->execute([$title, $body, $imagePath, $status, $postId]);
            setFlash('success', 'Innlegget er oppdatert.');
            redirect($back === 'manage' ? 'pages/post-manage.php' : 'pages/dashboard.php');
        }
    }

    // Re-populate $post on validation error
    $post['title']  = $title;
    $post['body']   = $body;
    $post['status'] = $status;
}

define('PAGE_TITLE', 'Rediger innlegg');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Rediger innlegg</h1>
</div>

<div class="content-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-panel">
                    <form method="post" enctype="multipart/form-data">
                        <?= csrfField() ?>
                        <input type="hidden" name="back" value="<?= e($back) ?>">

                        <div class="mb-3">
                            <label for="title" class="form-label">Tittel</label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="<?= e($post['title']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Innhold</label>
                            <textarea class="form-control" id="body" name="body"
                                      rows="12"><?= e($post['body']) ?></textarea>
                        </div>

                        <?php if ($post['image_path']): ?>
                            <div class="mb-3">
                                <label class="form-label">N&aring;v&aelig;rende bilde</label>
                                <div class="d-flex align-items-start gap-3">
                                    <img src="<?= uploadUrl($post['image_path']) ?>" alt=""
                                         class="img-fluid rounded" style="max-height:140px;">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox"
                                               id="remove_image" name="remove_image" value="1">
                                        <label class="form-check-label text-danger" for="remove_image">
                                            Fjern bilde
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <?= $post['image_path'] ? 'Erstatt bilde' : 'Bilde' ?>
                                (valgfritt, maks 5 MB)
                            </label>
                            <input type="file" class="form-control" id="image" name="image"
                                   accept="image/*">
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" style="max-width:200px;">
                                <option value="pending"  <?= $post['status'] === 'pending'  ? 'selected' : '' ?>>Venter</option>
                                <option value="approved" <?= $post['status'] === 'approved' ? 'selected' : '' ?>>Godkjent</option>
                                <option value="rejected" <?= $post['status'] === 'rejected' ? 'selected' : '' ?>>Avsl&aring;tt</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gold">Lagre endringer</button>
                            <a href="<?= baseUrl($back === 'manage' ? 'pages/post-manage.php' : 'pages/dashboard.php') ?>"
                               class="btn btn-outline-gold">Avbryt</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
