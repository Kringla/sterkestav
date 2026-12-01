<?php
/**
 * Helper functions: CSRF, flash messages, sanitization, URL helpers
 */

function baseUrl(string $path = ''): string {
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

function assetUrl(string $path): string {
    return baseUrl('assets/' . ltrim($path, '/'));
}

function uploadUrl(string $path): string {
    return baseUrl('uploads/' . ltrim($path, '/'));
}

function mgmtUrl(string $path = ''): string {
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['mgmt_url'], '/') . '/' . ltrim($path, '/');
}

// CSRF token generation and validation
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

function verifyCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Flash messages (stored in session, shown once).
// The session is shared with mgmt, which uses 'flash' with another structure.
function setFlash(string $type, string $message): void {
    $_SESSION['site_flash'][$type] = $message;
}

function getFlash(string $type): ?string {
    if (isset($_SESSION['site_flash'][$type])) {
        $msg = $_SESSION['site_flash'][$type];
        unset($_SESSION['site_flash'][$type]);
        return $msg;
    }
    return null;
}

function showFlashes(): string {
    $html = '';
    foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $type => $bsClass) {
        $msg = getFlash($type);
        if ($msg) {
            $html .= '<div class="alert alert-' . $bsClass . ' alert-dismissible fade show" role="alert">'
                    . htmlspecialchars($msg)
                    . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }
    return $html;
}

// Sanitization
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// True when the password contains one of the first names or birth dates (Y-m-d).
// Spaces and punctuation are ignored, so 23.12.1967 counts as 23121967.
function passwordHasPersonalInfo(string $password, array $firstNames, array $birthDates): bool {
    $plain = (string) preg_replace('/[^\p{L}\p{N}]+/u', '', mb_strtolower($password));

    foreach ($firstNames as $names) {
        foreach (preg_split('/[\s-]+/u', mb_strtolower((string) $names)) as $name) {
            // Shorter names would match too many ordinary passwords
            if (mb_strlen($name) >= 3 && str_contains($plain, $name)) {
                return true;
            }
        }
    }

    foreach ($birthDates as $birthDate) {
        $date = DateTime::createFromFormat('!Y-m-d', (string) $birthDate);
        if (!$date || $date->format('Y') < 1) {
            continue; // Missing or 0000-00-00
        }
        foreach (['dmY', 'dmy', 'Ymd'] as $format) {
            if (str_contains($plain, $date->format($format))) {
                return true;
            }
        }
    }

    return false;
}

// Redirect helper
function redirect(string $path): never {
    header('Location: ' . baseUrl($path));
    exit;
}

// Format date as "23. januar 2026"
function formatNorwegianDate(string $datetime): string {
    $months = [
        1 => 'januar', 2 => 'februar', 3 => 'mars', 4 => 'april',
        5 => 'mai', 6 => 'juni', 7 => 'juli', 8 => 'august',
        9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember',
    ];
    $ts = strtotime($datetime);
    $day = (int) date('j', $ts);
    $month = $months[(int) date('n', $ts)];
    $year = date('Y', $ts);
    return "$day. $month $year";
}

// Load dynamic gallery items from DB for a page/grid
function loadGalleryItems(string $page, string $grid): array {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'SELECT file, caption FROM gallery_items
         WHERE page = ? AND grid = ?
         ORDER BY sort_order, created_at'
    );
    $stmt->execute([$page, $grid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Send a plain-text email. Uses configured SMTP if smtp_host is set, otherwise mail().
function sendMail(string $to, string $subject, string $body): bool {
    $config  = require __DIR__ . '/../config/config.php';
    $from    = $config['mail_from'] ?? 'noreply@sterkestav.no';
    $subject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    if (!empty($config['smtp_host'])) {
        return _smtpSend($config, $from, $to, $subject, $body);
    }

    $headers = "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8";
    return mail($to, $subject, $body, $headers);
}

function _smtpSend(array $cfg, string $from, string $to, string $subject, string $body): bool {
    $host    = $cfg['smtp_host'];
    $port    = (int) ($cfg['smtp_port'] ?? 587);
    $secure  = $cfg['smtp_secure'] ?? 'tls';
    $user    = $cfg['smtp_user'] ?? '';
    $pass    = $cfg['smtp_pass'] ?? '';

    $address = ($secure === 'ssl' ? 'ssl://' : '') . $host;
    $sock = @fsockopen($address, $port, $errno, $errstr, 10);
    if (!$sock) {
        error_log("sendMail: cannot connect to {$host}:{$port} — {$errstr}");
        return false;
    }

    $read = fn() => fgets($sock, 512);
    $send = function (string $cmd) use ($sock, &$read): string {
        fputs($sock, $cmd . "\r\n");
        return $read();
    };

    $read(); // 220 greeting
    $send("EHLO localhost");
    // consume multi-line EHLO response
    while (($line = $read()) && substr($line, 3, 1) === '-');

    if ($secure === 'tls') {
        $send("STARTTLS");
        stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $send("EHLO localhost");
        while (($line = $read()) && substr($line, 3, 1) === '-');
    }

    if ($user !== '') {
        $send("AUTH LOGIN");
        $send(base64_encode($user));
        $resp = $send(base64_encode($pass));
        if (substr(trim($resp), 0, 3) !== '235') {
            error_log("sendMail: AUTH failed — {$resp}");
            fclose($sock);
            return false;
        }
    }

    $send("MAIL FROM: <{$from}>");
    $send("RCPT TO: <{$to}>");
    $send("DATA");
    $msg  = "From: {$from}\r\nTo: {$to}\r\nSubject: {$subject}\r\n";
    $msg .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $msg .= str_replace("\n.", "\n..", $body) . "\r\n.";
    $resp = $send($msg);
    $send("QUIT");
    fclose($sock);

    return substr(trim($resp), 0, 3) === '250';
}

// Check if current page matches path (for active nav)
function isActivePage(string $path): bool {
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = rtrim(parse_url(baseUrl(), PHP_URL_PATH), '/');
    $check = $base . '/' . ltrim($path, '/');
    return rtrim($current, '/') === rtrim($check, '/');
}
