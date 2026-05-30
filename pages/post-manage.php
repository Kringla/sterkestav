<?php
/**
 * Post management – Admin: approve/reject pending posts
 */
require_once __DIR__ . '/../includes/auth.php';
requirePostManager();

$pdo = getDbConnection();

// Handle approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token  = $_POST['csrf_token'] ?? '';
    $postId = (int) ($_POST['post_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if (verifyCsrf($token) && $postId > 0 && in_array($action, ['approved', 'rejected'], true)) {
        $stmt = $pdo->prepare('UPDATE posts SET status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$action, $postId]);
        $label = $action === 'approved' ? 'godkjent' : 'avslått';
        setFlash('success', "Posten ble $label.");
    }
    redirect('pages/post-manage.php');
}

define('PAGE_TITLE', 'Administrer poster');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$stmt = $pdo->query('
    SELECT p.*, COALESCE(u.bruker, \'[ukjent]\') AS display_name
    FROM posts p
    LEFT JOIN brukere u ON u.ID = p.user_id
    WHERE p.status = "pending"
    ORDER BY p.created_at ASC
');
$pending = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Ventende poster</h1>
</div>

<div class="content-wrap">
    <div class="container">
        <?php if (empty($pending)): ?>
            <div class="text-center py-5">
                <p class="text-muted">Ingen ventende poster.</p>
                <a href="<?= baseUrl('pages/dashboard.php') ?>" class="btn btn-outline-gold">Tilbake til nyheter</a>
            </div>
        <?php else: ?>
            <?php foreach ($pending as $post): ?>
                <div class="post-card">
                    <div class="post-meta">
                        <?= e($post['display_name']) ?> &middot;
                        <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                    </div>
                    <h3><?= e($post['title']) ?></h3>
                    <?php if ($post['image_path']): ?>
                        <img src="<?= uploadUrl($post['image_path']) ?>" alt=""
                             class="img-fluid rounded my-2" style="max-height:200px;">
                    <?php endif; ?>
                    <div class="post-body mb-3"><?= $post['body'] ?></div>

                    <div class="d-flex gap-2">
                        <form method="post" class="d-inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="btn btn-success btn-sm">Godkjenn</button>
                        </form>
                        <form method="post" class="d-inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            <input type="hidden" name="action" value="rejected">
                            <button type="submit" class="btn btn-danger btn-sm">Avsl&aring;</button>
                        </form>
                        <a href="<?= baseUrl('pages/post-edit.php') ?>?id=<?= $post['id'] ?>&back=manage"
                           class="btn btn-outline-gold btn-sm">Rediger</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
