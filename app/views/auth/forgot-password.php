<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Spaces Admin - Forgot Password</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8F%A0%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars(rtrim(URLROOT, '/') . '/assets/css/admin.css', ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100"
      style="background: linear-gradient(135deg, #0a0e1a 0%, #0d2a35 50%, #0a1628 100%);">
    <div class="w-100" style="max-width:420px;padding:1rem;">
        <div class="text-center mb-4">
            <h1 class="fw-bold text-white fs-3 mb-1">Real Spaces</h1>
            <p class="text-uppercase small mb-0" style="color:rgba(89,212,255,.6);letter-spacing:.12em;">Password Reset</p>
        </div>

        <div class="login-card p-4">
            <h2 class="text-white fs-5 fw-semibold mb-1">Forgot password</h2>
            <p class="mb-4 small" style="color:rgba(255,255,255,.45);">Enter your admin email to receive a reset link.</p>

            <?php if (!empty($error)): ?>
            <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2 rounded"
                 style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);">
                <span class="material-symbols-outlined text-danger" style="font-size:18px;">error</span>
                <p class="small text-danger mb-0"><?= htmlspecialchars($error) ?></p>
            </div>
            <?php endif; ?>

            <?php if (!empty($message)): ?>
            <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2 rounded"
                 style="background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.3);">
                <span class="material-symbols-outlined text-success" style="font-size:18px;">check_circle</span>
                <p class="small text-success mb-0"><?= htmlspecialchars($message) ?></p>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= htmlspecialchars(auth_page_url('forgot-password'), ENT_QUOTES, 'UTF-8') ?>" novalidate>
                <div class="mb-4">
                    <label class="d-block small mb-1 fw-medium" style="color:rgba(255,255,255,.7);">Admin Email Address</label>
                    <div class="position-relative">
                        <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3" style="color:rgba(255,255,255,.3);font-size:18px;">mail</span>
                        <input type="email" name="email" class="input-field" style="padding-left:2.5rem;"
                               placeholder="admin@example.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn-login d-flex align-items-center justify-content-center gap-2">
                    Send Reset Link
                    <span class="material-symbols-outlined" style="font-size:18px;">send</span>
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="<?= htmlspecialchars(auth_page_url('login'), ENT_QUOTES, 'UTF-8') ?>" class="small text-decoration-none" style="color:rgba(89,212,255,.75);">Back to login</a>
            </div>
        </div>
    </div>
    <script src="<?= htmlspecialchars(rtrim(URLROOT, '/') . '/assets/js/admin/icon-shim.js', ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
