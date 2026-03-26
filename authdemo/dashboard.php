<?php
/**
 * dashboard.php — protected page visible only after login.
 */
require __DIR__ . '/auth.php';

// Kick unauthenticated visitors back to the login form
require_login();

$user = htmlspecialchars($_SESSION['user']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — ViaTap Auth Demo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="card">
    <h1>Dashboard</h1>
    <p class="subtitle">You're logged in</p>

    <p class="welcome">
      Welcome back, <strong><?= $user ?></strong>.
      This page is session-protected — only authenticated users can see it.
    </p>

    <a href="logout.php" class="btn btn-secondary">Log Out</a>

    <p class="meta">
      Server time: <?= date('Y-m-d H:i:s') ?>
    </p>
  </div>

</body>
</html>
