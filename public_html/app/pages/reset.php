<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

send_security_headers();
session_boot();
$pdo = db();
$pdo->exec('DELETE FROM password_resets WHERE expires_at < (NOW() - INTERVAL 1 DAY)');

$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$row = null;
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $st = $pdo->prepare(
        'SELECT pr.id, pr.user_id, u.username FROM password_resets pr JOIN users u ON u.id = pr.user_id '
        . 'WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > NOW() AND u.is_active = 1 LIMIT 1'
    );
    $st->execute([hash('sha256', $token)]);
    $row = $st->fetch() ?: null;
}

$errors = [];
if ($row !== null && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $pass  = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');
    if (strlen($pass) < 12) {
        $errors[] = 'Password must be at least 12 characters.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Password confirmation does not match.';
    }
    if (!$errors) {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($pass, pw_algo()), $row['user_id']]);
        $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')->execute([$row['user_id']]);
        $pdo->prepare('DELETE FROM login_attempts WHERE username = ?')->execute([$row['username']]);
        $pdo->commit();
        audit('password_reset_done', 'user', (int)$row['user_id']);
        header('Location: ' . url('login') . '?reset=1');
        exit;
    }
}

html_head('Reset password');
?>
<main class="container py-5" style="max-width:420px">
  <div class="card"><div class="card-body p-4">
    <h1 class="h4 brand mb-3">Choose a new password</h1>
    <?php if ($row === null): ?>
      <div class="alert alert-danger">This reset link is invalid or has expired.</div>
      <a href="<?= e(url('forgot')) ?>">Request a new link</a>
    <?php else: ?>
      <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
      <form method="post" action="<?= e(url('reset')) ?>" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div class="mb-3">
          <label for="password" class="form-label">New password (min. 12 characters)</label>
          <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" required autofocus>
            <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="Show password" aria-pressed="false" title="Show password" hidden><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="mb-3">
          <label for="password2" class="form-label">Repeat new password</label>
          <input type="password" class="form-control" id="password2" name="password2" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-brand w-100">Update password</button>
      </form>
      <script src="<?= e(asset('/assets/js/login.js')) ?>" defer></script>
    <?php endif; ?>
  </div></div>
</main>
<?php html_foot();
