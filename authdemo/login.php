<?php
/**
 * login.php — shows the login form and processes submissions.
 */
require __DIR__ . '/auth.php';

// Already logged in? Skip straight to the dashboard.
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

// ── Handle form submission ───────────────────────────────
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (check_credentials($username, $password)) {
        // Store the username in the session and redirect
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password. Please try again.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — ViaTap Auth Demo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="card">
    <h1>Sign In</h1>
    <p class="subtitle">ViaTap Auth Demo on xneelo</p>

    <?php if ($error): ?>
      <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <label for="username">Username</label>
      <input
        type="text"
        id="username"
        name="username"
        required
        autocomplete="username"
        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
      >

      <label for="password">Password</label>
      <input
        type="password"
        id="password"
        name="password"
        required
        autocomplete="current-password"
      >

      <button type="submit" class="btn btn-primary">Log In</button>
    </form>
  </div>

</body>
</html>
