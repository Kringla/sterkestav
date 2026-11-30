<?php
/**
 * Documents shared with mgmt: the table dokumenter and the files in
 * <common_path>/dokumenter/. This app only gives out documents with
 * tilgang = 'medloper'. The rest are available in mgmt only.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

function documentsDir(): string {
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['common_path'] ?? '', '/\\') . '/dokumenter/';
}

// Link to a document by its fixed key, so the file name can change in the table
function documentUrl(string $key): string {
    return baseUrl('document.php?key=' . rawurlencode($key));
}

// One active document that all members may see, looked up by key or file name
function findMemberDocument(string $column, string $value): ?array {
    $column = $column === 'filnavn' ? 'filnavn' : 'nokkel';
    $stmt = getDbConnection()->prepare(
        "SELECT * FROM dokumenter WHERE $column = ? AND aktiv = 1 AND tilgang = 'medloper'"
    );
    $stmt->execute([$value]);
    return $stmt->fetch() ?: null;
}

// <li> links to all documents in a category, in the order set in the table
function documentListItems(string $category): string {
    $stmt = getDbConnection()->prepare(
        "SELECT nokkel, tittel FROM dokumenter
         WHERE kategori = ? AND aktiv = 1 AND tilgang = 'medloper'
         ORDER BY sortering, tittel"
    );
    $stmt->execute([$category]);

    $html = '';
    foreach ($stmt->fetchAll() as $doc) {
        $html .= '<li><a href="' . e(documentUrl($doc['nokkel'])) . '" target="_blank">'
            . e($doc['tittel']) . " &rarr;</a></li>\n";
    }
    return $html;
}
