<?php
/**
 * Dashboard – member landing page with approved news posts
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'For medløperne');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$user = getCurrentUser();

// Fetch approved posts
$pdo = getDbConnection();
$stmt = $pdo->query('
    SELECT p.*, COALESCE(NULLIF(u.brukernavn, \'\'), u.bruker, \'[ukjent]\') AS display_name
    FROM posts p
    LEFT JOIN brukere u ON u.ID = p.user_id
    WHERE p.status = "approved"
    ORDER BY p.created_at DESC
    LIMIT 50
');
$posts = $stmt->fetchAll();

// Count pending posts for admins
$pendingCount = 0;
if (isAdmin()) {
    $pendingCount = (int) $pdo->query('SELECT COUNT(*) FROM posts WHERE status = "pending"')->fetchColumn();
}
?>

<div class="page-header">
    <h1>For medl&oslash;perne</h1>
</div>

<div class="content-wrap">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="mb-0">Velkommen, <strong><?= e($user['display_name']) ?></strong>!</p>
            <div>
                <?php if (isAdmin() && $pendingCount > 0): ?>
                    <a href="<?= baseUrl('pages/post-manage.php') ?>" class="btn btn-outline-gold me-2">
                        Ventende poster (<?= $pendingCount ?>)
                    </a>
                <?php endif; ?>
                <a href="<?= baseUrl('pages/post-submit.php') ?>" class="btn btn-gold">Foresl&aring; nyhet</a>
            </div>
        </div>

        <?php if (empty($posts)): ?>
            <div class="text-center py-5">
                <p style="color: var(--text-muted);">Ingen nyheter publisert enn&aring;.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="post-card">
                            <div class="post-meta">
                                <?= e($post['display_name']) ?> &middot;
                                <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                            </div>
                            <h3><?= e($post['title']) ?></h3>
                            <?php if ($post['image_path']): ?>
                                <img src="<?= uploadUrl($post['image_path']) ?>" alt=""
                                     class="img-fluid rounded my-2 post-img"
                                     style="max-height:200px; width:100%; object-fit:cover;">
                            <?php endif; ?>
                            <div class="post-body"><?= $post['body'] ?></div>
                            <button class="se-mer-btn" type="button">Se mer &hellip;</button>
                            <?php if (isAdmin() || !empty($_SESSION['mgmt_admsek'])): ?>
                                <a href="<?= baseUrl('pages/post-edit.php') ?>?id=<?= $post['id'] ?>&back=dashboard"
                                   class="post-edit-btn">Rediger</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
window.addEventListener('load', function () {
    document.querySelectorAll('.post-card').forEach(function (card) {
        var btn = card.querySelector('.se-mer-btn');
        var constrainedH = card.getBoundingClientRect().height;

        // Measure natural (unconstrained) height via a hidden clone
        var clone = card.cloneNode(true);
        clone.style.cssText = [
            'position:absolute',
            'visibility:hidden',
            'pointer-events:none',
            'aspect-ratio:unset',
            'height:auto',
            'width:' + card.offsetWidth + 'px'
        ].join(';');
        document.body.appendChild(clone);
        var naturalH = clone.getBoundingClientRect().height;
        document.body.removeChild(clone);

        if (naturalH > constrainedH + 4) {
            card.classList.add('has-overflow');
        }

        btn.addEventListener('click', function () {
            card.classList.add('expanded');
            card.classList.remove('has-overflow');
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
