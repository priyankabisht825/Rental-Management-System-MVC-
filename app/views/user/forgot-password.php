<div class="auth-container">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="glass-card p-5 mt-5">
          <h3 class="fw-bold mb-2">Forgot Password?</h3>
          <p class="text-muted mb-4">Apna registered email dalein, hum reset link bhejenge.</p>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label fw-600">Email Address</label>
              <input type="email" name="email" class="form-control form-control-premium"
                     placeholder="name@example.com" required>
            </div>
            <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
              Send Reset Link
            </button>
          </form>
          <div class="text-center mt-3">
            <a href="<?= htmlspecialchars($userPageUrl('login'), ENT_QUOTES, 'UTF-8') ?>" class="text-primary small">Back to Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
