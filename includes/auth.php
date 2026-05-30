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

        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path'     => '/',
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

    // Set session
    $_SESSION['user_id']      = $user['ID'];
    $_SESSION['user_name']    = $user['bruker'];
    $_SESSION['display_name'] = !empty($user['brukernavn']) ? $user['brukernavn'] : $user['bruker'];
    $_SESSION['role']         = $user['admin'] ? 'admin' : 'member';
    $_SESSION['mgmt_admsek']  = !empty($user['admsek']);
    $_SESSION['mgmt_regn']    = !empty($user['regn']);
    $_SESSION['mgmt_varer']   = !empty($user['varer']);

    session_regenerate_id(true);

    if ($remember) {
        setcookie(
            session_name(),
            session_id(),
            ['expires' => time() + 30 * 24 * 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']
        );
    }

    return true;
}

function logout(): void {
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
    return isset($_SESSION['user_id']);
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

function hasMgmtAccess(): bool {
    return isLoggedIn() && (
        ($_SESSION['role'] ?? '') === 'admin' ||
        !empty($_SESSION['mgmt_admsek']) ||
        !empty($_SESSION['mgmt_regn']) ||
        !empty($_SESSION['mgmt_varer'])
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

// Initialize session on include
initSession();
