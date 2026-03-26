<?php
/**
 * auth.php — shared authentication helpers.
 *
 * Include this at the top of every page that needs
 * session access or login protection.
 */

// Start the session (must happen before any output)
session_start();

// Hide raw PHP warnings from visitors
error_reporting(0);
ini_set('display_errors', '0');

// ── Demo credentials (swap for a database lookup later) ──
define('DEMO_USER', 'admin');
define('DEMO_PASS', 'pass123');

/**
 * Check whether the current visitor is logged in.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

/**
 * Redirect away if the visitor is NOT logged in.
 * Call this at the top of any protected page.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Validate credentials against the demo values.
 * Returns true on match, false otherwise.
 */
function check_credentials(string $username, string $password): bool
{
    return $username === DEMO_USER && $password === DEMO_PASS;
}
