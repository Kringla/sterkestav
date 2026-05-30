<?php
/**
 * Gallery upload – POST-handler for admin/admsek image uploads
 */
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !canManageGallery()) {
    echo json_encode(['ok' => false, 'error' => 'Ingen tilgang.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'error' => 'Ugyldig forespørsel.']);
    exit;
}

$allowedPages = ['rarities', 'photos-videos', 'scrapbook'];
$allowedGrids = ['nansen', 'honorary', 'admiral', 'festivals', 'clippings', 'letters', 'speeches'];

$page    = $_POST['page'] ?? '';
$grid    = $_POST['grid'] ?? '';
$caption = trim($_POST['caption'] ?? '');

if (!in_array($page, $allowedPages, true) || !in_array($grid, $allowedGrids, true)) {
    echo json_encode(['ok' => false, 'error' => 'Ugyldig side eller grid.']);
    exit;
}

if (empty($_FILES['image']['tmp_name'])) {
    echo json_encode(['ok' => false, 'error' => 'Ingen fil mottatt.']);
    exit;
}

$file     = $_FILES['image'];
$allowed  = ['image/jpeg', 'image/png'];
$finfo    = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

if (!in_array($mimeType, $allowed, true)) {
    echo json_encode(['ok' => false, 'error' => 'Kun JPG og PNG er tillatt.']);
    exit;
}

if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['ok' => false, 'error' => 'Filen er for stor (maks 5 MB).']);
    exit;
}

$ext      = $mimeType === 'image/png' ? 'png' : 'jpg';
$filename = 'gallery_' . uniqid() . '.' . $ext;
$destDir  = __DIR__ . '/../assets/images/';
$destPath = $destDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['ok' => false, 'error' => 'Filen kunne ikke lagres.']);
    exit;
}

$pdo  = getDbConnection();
$stmt = $pdo->prepare(
    'SELECT COALESCE(MAX(sort_order), 0) + 1 FROM gallery_items WHERE page = ? AND grid = ?'
);
$stmt->execute([$page, $grid]);
$sortOrder = (int) $stmt->fetchColumn();

$pdo->prepare(
    'INSERT INTO gallery_items (page, grid, file, caption, sort_order)
     VALUES (?, ?, ?, ?, ?)'
)->execute([$page, $grid, $filename, $caption, $sortOrder]);

echo json_encode(['ok' => true, 'file' => $filename, 'caption' => $caption]);
