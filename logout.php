<?php
/**
 * Logout handler – destroy session and redirect to front page
 */
require_once __DIR__ . '/includes/auth.php';

logout();

// Start a fresh session so the flash message survives the redirect.
// logout() deleted the cookie, so a new ID is needed to get a new cookie sent.
session_start();
session_regenerate_id(true);
setFlash('info', 'Du er nå logget ut.');
redirect('');
