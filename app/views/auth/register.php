<?php

/** @var array $old */
/** @var string|null $error */
require_once __DIR__ . '/../../lib/url.php';
$registerAction = app_url('/register');
?>
<div class="row justify-content-center">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <strong>Register</strong>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger py-2">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        <form method="post" action="<?= $registerAction ?>" class="d-grid gap-3">
          <div>
            <label class="form-label">Username</label>
            <input type="text"
              name="username"
              value="<?= htmlspecialchars($old['username']) ?>"
              class="form-control"
              autocomplete="username">
          </div>
          <div>
            <label class="form-label">Password</label>
            <input type="password"
              name="password"
              class="form-control"
              autocomplete="current-password">
          </div>
          <div>
            <label class="form-label">Konfirmasi Password</label>
            <input type="password"
              name="confirm_password"
              class="form-control"
              autocomplete="current-password">
          </div>
          <button type="submit" class="btn btn-primary w-100">
            Daftar
          </button>
          <a href="/login" class="btn btn-secondary w-100">
            Login
          </a>
        </form>
      </div>
    </div>
  </div>
</div>