<div class="auth-container">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="glass-card p-5 mt-5">
          <h3 class="fw-bold mb-4">Set New Password</h3>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <a href="<?= htmlspecialchars($userPageUrl('login'), ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-outline-primary w-100">Go to Login</a>
          <?php elseif ($validToken): ?>
            <form method="POST">
              <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
              <div class="mb-3">
                <label class="form-label fw-600">New Password</label>
                <input type="password" name="password" class="form-control form-control-premium"
                       placeholder="••••••••" required minlength="8">
              </div>
              <div class="mb-4">
                <label class="form-label fw-600">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control form-control-premium"
                       placeholder="••••••••" required minlength="8">
              </div>
              <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                Update Password
              </button>
            </form>
          <?php endif; ?>

          <div class="text-center mt-3">
            <a href="<?= htmlspecialchars($userPageUrl('login'), ENT_QUOTES, 'UTF-8') ?>" class="text-primary small">Back to Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
