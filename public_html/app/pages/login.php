<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

send_security_headers();
if (current_user() !== null) {
    header('Location: ' . url('home'));
    exit;
}

$error = '';
$notice = (($_GET['reset'] ?? '') === '1') ? 'Your password has been updated. Please sign in.' : '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (login_blocked($username)) {
        $error = 'Too many failed attempts. Please try again in 15 minutes.';
    } elseif ($username !== '' && $password !== '' && attempt_login($username, $password)) {
        header('Location: ' . url('home'));
        exit;
    } else {
        $error = 'Incorrect username or password.';
    }
}

html_head('Sign in');
?>
<main class="container py-5" style="max-width:420px">
  <div class="card"><div class="card-body p-4">
    <h1 class="h4 brand mb-1">MJS Dashboard</h1>
    <p class="text-muted mb-4">PT Multitama Jaya Sentosa</p>
    <?php if ($notice !== ''): ?>
      <div class="alert alert-success" role="status"><?= e($notice) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
      <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('login')) ?>" autocomplete="on">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" maxlength="50" autocomplete="username" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
          <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="Show password" aria-pressed="false" title="Show password" hidden><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-brand w-100">Sign in</button>
    </form>
    <p class="mt-3 mb-0 text-center"><a href="<?= e(url('forgot')) ?>">Forgot password?</a></p>
  </div></div>
</main>
<script src="<?= e(asset('/assets/js/login.js')) ?>" defer></script>
<?php html_foot();
