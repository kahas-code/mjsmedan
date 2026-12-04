<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}

send_security_headers();
session_boot();

$sent = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $email = trim((string)($_POST['email'] ?? ''));
    $pdo = db();
    $ip = client_ip();

    $st = $pdo->prepare('SELECT COUNT(*) FROM password_resets WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $st->execute([$ip]);
    $tooMany = ((int)$st->fetchColumn() >= 5);

    if (!$tooMany && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $st->execute([$email]);
        $uid = $st->fetchColumn();
        if ($uid) {
            $st = $pdo->prepare('SELECT COUNT(*) FROM password_resets WHERE user_id = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
            $st->execute([$uid]);
            if ((int)$st->fetchColumn() < 3) {
                $token = bin2hex(random_bytes(32));
                $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')->execute([$uid]);
                $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at, ip) VALUES (?, ?, (NOW() + INTERVAL 30 MINUTE), ?)')
                    ->execute([$uid, hash('sha256', $token), $ip]);
                $link = dashboard_base_url() . url('reset') . '?token=' . $token;
                $body = "Someone asked to reset the password for the MJS Dashboard.\n\n"
                    . "Open this link within 30 minutes to choose a new password:\n$link\n\n"
                    . "If you did not ask for this, ignore this email. Your password stays the same.\n";
                send_plain_mail($email, 'Reset your MJS Dashboard password', $body);
                audit('password_reset_requested', 'user', (int)$uid);
            }
        }
    }
    $sent = true;   // pesan yang sama apa pun hasilnya
}

html_head('Forgot password');
?>
<main class="container py-5" style="max-width:420px">
  <div class="card"><div class="card-body p-4">
    <h1 class="h4 brand mb-3">Forgot password</h1>
    <?php if ($sent): ?>
      <div class="alert alert-success">If that email belongs to an account, a reset link has been sent. It is valid for 30 minutes.</div>
      <a href="<?= e(url('login')) ?>">Back to sign in</a>
    <?php else: ?>
      <p class="text-muted">Enter the email address of your account.</p>
      <form method="post" action="<?= e(url('forgot')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" maxlength="190" autocomplete="email" required autofocus>
        </div>
        <button type="submit" class="btn btn-brand w-100">Send reset link</button>
      </form>
      <p class="mt-3 mb-0"><a href="<?= e(url('login')) ?>">Back to sign in</a></p>
    <?php endif; ?>
  </div></div>
</main>
<?php html_foot();
