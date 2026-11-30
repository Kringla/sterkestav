<?php
/**
 * Delivers shared documents to logged-in members only.
 *
 * document.php?key=<nokkel> is used by the pages. Old links to
 * assets/documents/<file> arrive as ?file=<file> (see the .htaccess there).
 * The file name is always taken from the table dokumenter, never from the request.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/documents.php';
requireLogin();

function documentNotFound(): never {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Filen ble ikke funnet.');
}

$key  = is_string($_GET['key'] ?? null) ? $_GET['key'] : '';
$file = is_string($_GET['file'] ?? null) ? $_GET['file'] : '';

$doc = $key !== '' ? findMemberDocument('nokkel', $key) : findMemberDocument('filnavn', $file);
if (!$doc) {
    documentNotFound();
}

// Documents that mgmt builds on demand are fetched from mgmt, so they are up to date
if ($doc['generert']) {
    header('Location: ' . mgmtUrl('api/fil_vis.php?type=dokument&nokkel=' . rawurlencode($doc['nokkel'])));
    exit;
}

$mimeTypes = [
    'pdf'  => 'application/pdf',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
];

$name = basename($doc['filnavn']);
$ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
$path = documentsDir() . $name;

if (!isset($mimeTypes[$ext]) || !is_file($path)) {
    error_log('document.php: cannot deliver ' . $path);
    documentNotFound();
}

// Release the session lock so several documents on one page can load at once
session_write_close();

$disposition = $ext === 'pdf' ? 'inline' : 'attachment';

// filename* keeps æ, ø and å. filename is the plain ASCII fallback
header('Content-Type: ' . $mimeTypes[$ext]);
header('Content-Disposition: ' . $disposition
    . '; filename="' . preg_replace('/[^\x20-\x7E]|"/u', '_', $name) . '"'
    . "; filename*=UTF-8''" . rawurlencode($name));
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
header_remove('Pragma');

readfile($path);
