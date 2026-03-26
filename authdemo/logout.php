<?php
/**
 * logout.php — destroys the session and sends the user
 * back to the login page.
 */
require __DIR__ . '/auth.php';

// Wipe session data and destroy the session
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
