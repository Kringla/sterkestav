<?php
/**
 * Authentication: session management, login, logout, access control
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $config = require __DIR__ . '/../config/config.php';
        $sessionName = $config['session_name'] ?? 'STERKESTAV';
        $lifetime    = $config['session_lifetime'] ?? 7200;
        // Shares the login with mgmt on a subdomain. Must match mgmt; empty locally.
        $domain      = $config['session_domain'] ?? '';

        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path'     => '/',
            'domain'   => $domain,
            'httponly'  => true,
            'samesite'  => 'Lax',
        ]);
        session_start();
    }
}

function login(string $username, string $password, bool $remember = false): bool {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM brukere WHERE bruker = ? AND IsActive = 1 LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['passord'])) {
        return false;
    }

    setUserSession($user);

    session_regenerate_id(true);

    if ($remember) {
        setcookie(
            session_name(),
            session_id(),
            [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/',
                'domain'   => session_get_cookie_params()['domain'],
                'httponly' => true,
                'samesite' => 'Lax',
            ]
        );
    }

    return true;
}

// Store the session fields this app reads, from a row in brukere
function setUserSession(array $user): void {
    $_SESSION['user_id']      = $user['ID'];
    $_SESSION['user_name']    = $user['bruker'];
    $_SESSION['display_name'] = !empty($user['brukernavn']) ? $user['brukernavn'] : $user['bruker'];
    $_SESSION['role']         = $user['admin'] ? 'admin' : 'member';
    $_SESSION['mgmt_admsek']  = !empty($user['admsek']);
    $_SESSION['mgmt_regn']    = !empty($user['regn']);
    $_SESSION['mgmt_varer']   = !empty($user['varer']);
    // Read-only roles open mgmt, but give no rights on this site
    $_SESSION['mgmt_admsek_ro'] = !empty($user['admsek_ro']);
    $_SESSION['mgmt_regn_ro']   = !empty($user['regn_ro']);
    $_SESSION['mgmt_varer_ro']  = !empty($user['varer_ro']);
    $_SESSION['must_change_password'] = !empty($user['bytt_passord']);
}

/**
 * Check the session user against the database, once per request.
 * Ends the session if the account is deactivated or deleted, and fills in
 * the fields this app needs when the login was made in mgmt.
 */
function refreshUserSession(int $userId): bool {
    static $checkedId = null;

    if ($checkedId === $userId && isset($_SESSION['display_name'])) {
        return true;
    }

    $stmt = getDbConnection()->prepare('SELECT * FROM brukere WHERE ID = ? AND IsActive = 1 LIMIT 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        return false;
    }

    setUserSession($user);
    $checkedId = $userId;
    return true;
}

/**
 * End "remember me" from mgmt, so it cannot log the user in again after logout.
 * Clearing the token in the database is what counts. The cookie is also removed.
 */
function forgetMgmtRememberMe(): void {
    $pdo     = getDbConnection();
    $userIds = isset($_SESSION['user_id']) ? [(int)$_SESSION['user_id']] : [];

    // A valid cookie also identifies the user, e.g. when the session has expired
    [$cookieId, $token] = array_pad(explode(':', (string)($_COOKIE['mgmt_remember'] ?? ''), 2), 2, '');
    if ($token !== '') {
        $stmt = $pdo->prepare('SELECT remember_token FROM brukere WHERE ID = ?');
        $stmt->execute([(int)$cookieId]);
        $hash = $stmt->fetchColumn();

        if ($hash && password_verify($token, $hash)) {
            $userIds[] = (int)$cookieId;
        }
    }

    $stmt = $pdo->prepare('UPDATE brukere SET remember_token = NULL WHERE ID = ?');
    foreach (array_unique($userIds) as $userId) {
        $stmt->execute([$userId]);
    }

    if (isset($_COOKIE['mgmt_remember'])) {
        $config = require __DIR__ . '/../config/config.php';
        // mgmt may have set the cookie with or without a domain (session_domain)
        foreach (array_unique(['', $config['session_domain'] ?? '']) as $domain) {
            setcookie('mgmt_remember', '', ['expires' => time() - 3600, 'path' => '/', 'domain' => $domain]);
        }
    }
}

function logout(): void {
    forgetMgmtRememberMe();

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && refreshUserSession((int)$_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}

function canManageGallery(): bool {
    return isLoggedIn() && (
        ($_SESSION['role'] ?? '') === 'admin' ||
        !empty($_SESSION['mgmt_admsek'])
    );
}

function canManagePosts(): bool {
    return isLoggedIn() && (
        ($_SESSION['role'] ?? '') === 'admin' ||
        !empty($_SESSION['mgmt_admsek'])
    );
}

// Any of the seven roles in mgmt, also the read-only ones
function hasMgmtAccess(): bool {
    return isLoggedIn() && (
        ($_SESSION['role'] ?? '') === 'admin' ||
        !empty($_SESSION['mgmt_admsek']) ||
        !empty($_SESSION['mgmt_regn']) ||
        !empty($_SESSION['mgmt_varer']) ||
        !empty($_SESSION['mgmt_admsek_ro']) ||
        !empty($_SESSION['mgmt_regn_ro']) ||
        !empty($_SESSION['mgmt_varer_ro'])
    );
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'           => $_SESSION['user_id'],
        'display_name' => $_SESSION['display_name'],
        'role'         => $_SESSION['role'],
    ];
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Du må logge inn for å se denne siden.');
        redirect('login.php');
    }
}

function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        setFlash('error', 'Du har ikke tilgang til denne siden.');
        redirect('pages/dashboard.php');
    }
}

function requirePostManager(): void {
    requireLogin();
    if (!canManagePosts()) {
        setFlash('error', 'Du har ikke tilgang til denne siden.');
        redirect('pages/dashboard.php');
    }
}

// True when brukere.bytt_passord = 1: the password was chosen by someone else
function mustChangePassword(): bool {
    return isLoggedIn() && !empty($_SESSION['must_change_password']);
}

// Nothing else can be used until the password is changed. Runs for every page
// that includes this file, also those without requireLogin(). mgmt redirects
// here too, from its own requireLogin().
function enforcePasswordChange(): void {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if (!in_array($script, ['change-password.php', 'logout.php'], true) && mustChangePassword()) {
        redirect('pages/change-password.php');
    }
}

// Initialize session on include
initSession();
enforcePasswordChange();
