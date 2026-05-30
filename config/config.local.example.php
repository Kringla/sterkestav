<?php
/**
 * Eksempel på lokal konfigurasjon
 *
 * INSTRUKSJONER:
 * 1. Kopier denne filen til config.local.php
 * 2. Oppdater verdiene med dine faktiske innstillinger
 * 3. config.local.php er i .gitignore og vil IKKE bli committet
 */

return [
    // Database-innstillinger
    'db_host' => 'hostmaster.onnet.no',   // Database server (localhost eller ekstern server)
    'db_name' => 'rlzrgpsx_sterkestav',    // Database-navn
    'db_user' => 'rlzrgpsx_stavbruker',      // Database bruker
    'db_pass' => 'Use!Web?',              // Database passord

    // Applikasjon-innstillinger
    'base_url' => '/',  // Base URL for applikasjonen (med trailing slash)
                                       // Lokalt: '/sterkestav/'
                                       // Produksjon: '/' eller '/path/to/app/'
	
    // Bilder for bildegalleri
    'persons_img_path' => '/home/rlzrgpsx/public_html/mgmt/assets/images/personer/',

    // Miljø (development/production)
    'environment' => 'production',    // development = vis feilmeldinger

    // Session-innstillinger (valgfritt)
    'session_name' => 'STERKESTAV',   // Session cookie navn
    'session_lifetime' => 7200,       // Session lengde i sekunder (2 timer)

    // Sikkerhet (valgfritt)
    'enable_csrf' => true,            // CSRF-beskyttelse (anbefalt: true)

    // E-post / SMTP — fyll inn eller fjern for å bruke PHP mail()
    // 'smtp_host'   => 'smtp.gmail.com',
    // 'smtp_port'   => 587,
    // 'smtp_user'   => 'din@gmail.com',
    // 'smtp_pass'   => 'app-passord',
    // 'smtp_secure' => 'tls',

    // Upload-innstillinger (valgfritt)
    'max_upload_size' => 10485760,    // Maks filstørrelse i bytes (10MB)
    'upload_dir' => __DIR__ . '/../uploads/bilag/',  // Upload-mappe
];
