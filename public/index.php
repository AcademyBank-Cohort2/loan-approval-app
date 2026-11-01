<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

if (current_user() !== null) {
    redirect('dashboard.php');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (attempt_login($username, $password)) {
        redirect('dashboard.php');
    }
    $error = 'Wrong username or password.';
}

$user = null;
$title = 'Staff login';
require __DIR__ . '/../src/views/header.php';
?>
<form method="post" class="card" style="max-width:460px">
  <?= csrf_field() ?>
  <?php if ($error): ?><div class="errors" style="padding-left:12px"><?= e($error) ?></div><?php endif; ?>
  <label for="username">Username</label>
  <input type="text" id="username" name="username" autocomplete="username" required>
  <label for="password">Password</label>
  <input type="password" id="password" name="password" autocomplete="current-password" required>
  <p><button type="submit">Log in</button></p>
  <p class="muted">Training accounts are listed in README.md.</p>
</form>
<?php render_footer();
