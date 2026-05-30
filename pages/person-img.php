<?php
/**
 * Image proxy for person photos – serves files from persons_img_path.
 * Requires login so images are not publicly accessible.
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$config  = require __DIR__ . '/../config/config.php';
$imgPath = rtrim($config['persons_img_path'] ?? '', '/\\') . DIRECTORY_SEPARATOR;

$file = $_GET['f'] ?? '';

// Allow only plain filenames: alphanumeric, dash, underscore, dot – no path separators
if (!preg_match('/^[\w\-]+\.jpg$/i', $file)) {
    http_response_code(400);
    exit;
}

$full = $imgPath . $file;

if (!is_file($full)) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/jpeg');
header('Content-Length: ' . filesize($full));
header('Cache-Control: private, max-age=86400');
readfile($full);
exit;
