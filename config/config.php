<?php
/**
 * Standard konfigurasjon for sterkestav
 *
 * VIKTIG: Ikke commit sensitiv informasjon her!
 * Bruk config.local.php for lokale/production overrides
 */

// Standard konfigurasjon (XAMPP lokalt)
$config = [
    'db_host' => '127.0.0.1',
    'db_name' => 'sterkestav',
    'db_user' => 'root',
    'db_pass' => '',
    'base_url' => '/sterkestav/',
    'mgmt_url' => '/mgmt/',

    // Filsystemsti til medløperbilder – override i config.local.php for produksjon
    'persons_img_path' => dirname(__DIR__, 2) . '/mgmt/assets/images/personer/',

    // E-post
    'mail_from'    => 'noreply@sterkestav.no',
    'smtp_host'    => '',      // Tom = bruk PHP mail() / sendmail
    'smtp_port'    => 587,
    'smtp_user'    => '',
    'smtp_pass'    => '',
    'smtp_secure'  => 'tls',   // 'tls' (STARTTLS/587) eller 'ssl' (465)
];

// Last inn lokale overrides hvis filen eksisterer
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    $local = require $localConfig;
    $config = array_merge($config, $local);
}

return $config;
