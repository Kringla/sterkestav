<?php
/**
 * Lokale overrides – XAMPP utvikling
 * Denne filen er i .gitignore og committes ikke.
 */

return [
    // Database (lokalt XAMPP)
    'db_host' => '127.0.0.1',
    'db_name' => 'sterkestav',
    'db_user' => 'root',
    'db_pass' => '',

    // URL-er (lokalt)
    'base_url' => '/sterkestav/',
    'mgmt_url' => '/mgmt/',

    // E-post – SMTP for lokal testing (fyll inn App Password)
    'mail_from'   => 'noreply@sterkestav.no',
    'smtp_host'   => 'smtp.gmail.com',
    'smtp_port'   => 587,
    'smtp_user'   => 'gerhard@ihlen.net',
    'smtp_pass'   => '',        // Gmail App Password her
    'smtp_secure' => 'tls',
];
