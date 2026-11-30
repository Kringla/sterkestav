<?php
/**
 * Members – Medløpere i Staven
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/documents.php';
requireLogin();

$pdo = getDbConnection();
$stmt = $pdo->query('SELECT bruker AS display_name, created_at AS user_registered FROM brukere WHERE IsActive = 1 ORDER BY bruker ASC');
$members = $stmt->fetchAll();

define('PAGE_TITLE', 'Medløpere i Staven');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Medl&oslash;perne i Staven</h1>
</div>

<!-- Audio player -->
<section class="content-section" style="padding:1.5rem 0;">
    <div class="container text-center">
        <p class="content-text mb-2">Klikk p&aring; &laquo;spill&raquo;-symbolet for &aring; starte, eller &laquo;stopp&raquo;-symbolet for &aring; stoppe!</p>
        <audio controls loop>
            <source src="<?= assetUrl('audio/Holmenko.mp3') ?>" type="audio/mpeg">
        </audio>
    </div>
</section>

<!-- PDF: Member list -->
<section class="content-section">
    <div class="container">
        <?php if (findMemberDocument('nokkel', 'medloperliste')): ?>
            <p class="content-text text-center">
                <a href="<?= e(documentUrl('medloperliste')) ?>" target="_blank" rel="noopener">
                    &Aring;pne oppdatert medl&oslash;perliste (PDF) &rarr;
                </a>
            </p>
        <?php endif; ?>
        <h4 class="section-title" style="color:#D62927; text-align:center; font-size:1.5rem;">
            De fleste opplysningene riktige!!
        </h4>
        <iframe class="pdf-viewer" src="<?= documentUrl('medloperliste-fast') ?>"
                style="height:900px;" title="Medlemsliste"></iframe>
    </div>
</section>

<!-- Database member list -->
<section class="content-section">
    <div class="container">
        <h4 class="section-title" style="color:#D62927; text-align:center; font-size:1.5rem;">
            Alle opplysningene riktige!!
        </h4>
        <div class="table-responsive">
            <table class="table table-dark-custom table-striped">
                <thead>
                    <tr>
                        <th>Navn</th>
                        <th>Medlem siden</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $m): ?>
                        <tr>
                            <td><?= e($m['display_name']) ?></td>
                            <td><?= $m['user_registered'] ? date('d.m.Y', strtotime($m['user_registered'])) : '&ndash;' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
