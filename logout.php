<?php
/**
 * Logout handler – destroy session and redirect to front page
 */
require_once __DIR__ . '/includes/auth.php';

logout();

// Start a fresh session so the flash message survives the redirect
session_start();
setFlash('info', 'Du er nå logget ut.');
redirect('');
