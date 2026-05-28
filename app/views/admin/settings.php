<?php
$admin   = $pageData['admin']   ?? [];
$message = $pageData['message'] ?? '';
$error   = $pageData['error']   ?? '';

$adminName    = htmlspecialchars($admin['name']  ?? ($_SESSION['admin_name']  ?? 'Admin'));
$adminEmail   = htmlspecialchars($admin['email'] ?? ($_SESSION['admin_email'] ?? ''));
$adminRole    = htmlspecialchars($admin['role']  ?? 'admin');
$adminPhone   = htmlspecialchars($admin['phone'] ?? '');
$adminBio     = htmlspecialchars($admin['bio']   ?? '');
$adminTheme   = $admin['theme'] ?? 'light';
$notifEmail   = (bool)($admin['notif_email']   ?? 1);
$notifBooking = (bool)($admin['notif_booking'] ?? 1);
$notifPayment = (bool)($admin['notif_payment'] ?? 0);
$notifSystem  = (bool)($admin['notif_system']  ?? 1);
$twoFactor    = (bool)($admin['two_factor']    ?? 0);
$storedAvatar = $admin['avatar_url'] ?? ($_SESSION['admin_avatar'] ?? '');
$avatarSrc    = safe_avatar_url($storedAvatar, (string)($admin['name'] ?? 'Admin'), '#6750A4');
$roleLabel = ucwords(str_replace('_', ' ', $adminRole));
?>

<div class="p-4">
  <!-- Header -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <h2 class="fw-bold mb-1">Account Settings</h2>
      <p class="text-muted mb-0">Manage your profile, security, and notification preferences.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary">Discard Changes</a>
      <button type="submit" form="profile-form" class="btn btn-primary">Save All Changes</button>
    </div>
  </div>

  <?php if ($message): ?>
  <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
    <span class="material-symbols-outlined">check_circle</span> <?= htmlspecialchars($message) ?>
  </div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
    <span class="material-symbols-outlined">error</span> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- Profile Info -->
    <div class="col-12 col-lg-8">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="rounded p-2 bg-primary bg-opacity-10 text-primary">
            <span class="material-symbols-outlined">person</span>
          </div>
          <h5 class="fw-semibold mb-0">Profile Information</h5>
        </div>
        <form id="profile-form" method="POST" action="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="settings_action" value="profile">
          <input type="hidden" name="theme" id="selected-theme" value="<?= htmlspecialchars($adminTheme) ?>">
          <input type="hidden" name="notif_email"   value="0">
          <input type="hidden" name="notif_booking"  value="0">
          <input type="hidden" name="notif_payment"  value="0">
          <input type="hidden" name="notif_system"   value="0">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small text-muted" for="s-name">Full Name</label>
              <input id="s-name" name="name" type="text" class="form-control" value="<?= $adminName ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small text-muted" for="s-email">Email Address</label>
              <input id="s-email" name="email" type="email" class="form-control" value="<?= $adminEmail ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small text-muted">Admin Role</label>
              <input type="text" class="form-control bg-light" readonly value="<?= $roleLabel ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small text-muted" for="s-phone">Phone Number</label>
              <input id="s-phone" name="phone" type="text" class="form-control" value="<?= $adminPhone ?>" placeholder="+91 ...">
            </div>
            <div class="col-12">
              <label class="form-label small text-muted" for="s-bio">Biography</label>
              <textarea id="s-bio" name="bio" class="form-control" rows="4" placeholder="Tell a little about yourself..."><?= $adminBio ?></textarea>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Avatar + Theme -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
      <div class="stat-card text-center">
        <div class="position-relative d-inline-block mb-3">
          <img id="avatar-preview" data-original="<?= $avatarSrc ?>" data-default-avatar="<?= inline_avatar_url((string)($admin['name'] ?? 'Admin'), '#6750A4') ?>" src="<?= $avatarSrc . (str_starts_with($avatarSrc, 'data:') ? '' : (strpos($avatarSrc, "?") === false ? "?v=".time() : "&v=".time())) ?>" alt="Avatar"
               class="rounded-circle border border-4 border-primary shadow-sm" style="width:120px;height:120px;object-fit:cover;">
          <label for="avatar-upload" class="position-absolute bottom-0 end-0 btn btn-primary btn-sm rounded-circle p-1" style="cursor:pointer;">
            <span class="material-symbols-outlined" style="font-size:18px;">photo_camera</span>
          </label>
        </div>
        <h5 class="fw-bold"><?= $adminName ?></h5>
        <p class="text-primary text-uppercase small fw-semibold mb-3"><?= $roleLabel ?></p>
        <form id="avatar-form" method="POST" action="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" class="d-grid gap-2">
          <input type="hidden" name="settings_action" value="avatar">
          <input type="file" id="avatar-upload" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none"
                 onchange="uploadAvatarAjax(this);">
          <button type="button" onclick="document.getElementById('avatar-upload').click()" class="btn btn-outline-secondary btn-sm">Change Avatar</button>
        </form>
        <button type="button" class="btn btn-link text-danger btn-sm mt-2" onclick="removeAvatarAjax()">Remove Photo</button>
      </div>

      <!-- Theme -->
      <div class="stat-card">
        <p class="section-label mb-3">Interface Theme</p>
        <div class="row g-2">
          <?php foreach (['light'=>['light_mode','Light'],'dark'=>['dark_mode','Dark']] as $t=>[$icon,$lbl]): ?>
          <div class="col-6">
            <button type="button" id="theme-<?= $t ?>" onclick="selectTheme('<?= $t ?>')"
                    class="btn w-100 d-flex flex-column align-items-center gap-1 py-3 <?= $adminTheme===$t ? 'btn-primary' : 'btn-outline-secondary' ?>">
              <span class="material-symbols-outlined"><?= $icon ?></span>
              <span class="small"><?= $lbl ?></span>
            </button>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Security -->
    <div class="col-12 col-lg-7">
      <div class="stat-card">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="rounded p-2 bg-secondary bg-opacity-10 text-secondary">
            <span class="material-symbols-outlined">lock_open</span>
          </div>
          <h5 class="fw-semibold mb-0">Security &amp; Password</h5>
        </div>
        <form method="POST" action="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>" class="row g-3">
          <input type="hidden" name="settings_action" value="password">
          <div class="col-12">
            <label class="form-label small text-muted" for="s-cur-pass">Current Password</label>
            <input id="s-cur-pass" name="current_password" type="password" class="form-control" placeholder="••••••••••••">
          </div>
          <div class="col-md-6">
            <label class="form-label small text-muted" for="s-new-pass">New Password</label>
            <input id="s-new-pass" name="new_password" type="password" class="form-control" placeholder="Min. 8 characters">
          </div>
          <div class="col-md-6">
            <label class="form-label small text-muted" for="s-conf-pass">Confirm New Password</label>
            <input id="s-conf-pass" name="confirm_password" type="password" class="form-control">
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-secondary">Update Password</button>
          </div>

          <!-- 2FA -->
          <div class="col-12 pt-3 border-top">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="fw-semibold mb-0 small">Two-Factor Authentication</p>
                <p class="text-muted mb-0" style="font-size:.8rem;">Adds an extra layer of security.</p>
              </div>
              <form method="POST" action="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>" id="tfa-form">
                <input type="hidden" name="settings_action" value="two_factor">
                <input type="hidden" name="two_factor" id="tfa-hidden" value="<?= $twoFactor ? '1' : '0' ?>">
                <div class="form-check form-switch mb-0">
                  <input class="form-check-input" type="checkbox" id="tfa-check"
                         <?= $twoFactor ? 'checked' : '' ?>
                         onchange="toggleTwoFactor(this.checked)">
                </div>
              </form>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Notifications -->
    <div class="col-12 col-lg-5">
      <div class="stat-card h-100">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="rounded p-2 bg-warning bg-opacity-10 text-warning">
            <span class="material-symbols-outlined">notifications_active</span>
          </div>
          <h5 class="fw-semibold mb-0">Notifications</h5>
        </div>
        <?php foreach ([
          ['notif_email',   'mail',       'Email Notifications',     'Daily property activity digests.',         $notifEmail],
          ['notif_booking', 'campaign',   'Booking Alerts',          'Real-time alerts for new bookings.',       $notifBooking],
          ['notif_payment', 'payments',   'Payment Confirmations',   'Alerts for completed transfers.',          $notifPayment],
          ['notif_system',  'bug_report', 'System Reports',          'Monthly platform performance stats.',      $notifSystem],
        ] as [$name,$icon,$title,$desc,$val]): ?>
        <label class="d-flex align-items-start justify-content-between gap-2 p-3 rounded mb-1 hover-bg" style="cursor:pointer;">
          <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-muted"><?= $icon ?></span>
            <div>
              <p class="fw-semibold small mb-0"><?= $title ?></p>
              <p class="text-muted mb-0" style="font-size:.75rem;"><?= $desc ?></p>
            </div>
          </div>
          <input name="<?= $name ?>" form="profile-form" type="checkbox" class="form-check-input mt-1 flex-shrink-0" value="1" <?= $val ? 'checked' : '' ?>>
        </label>
        <?php endforeach; ?>
        <div class="pt-3 mt-2 border-top">
          <button type="submit" form="profile-form" class="btn btn-primary w-100">Save Preferences</button>
        </div>
      </div>
    </div>

    <!-- Data Management -->
    <div class="col-12">
      <div class="stat-card d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
          <h6 class="fw-semibold mb-1">Data Management</h6>
          <p class="text-muted small mb-0">Download a copy of your data or deactivate your account access.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <a href="<?= htmlspecialchars(admin_page_url('settings', ['export' => 1]), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary d-flex align-items-center gap-1">
            <span class="material-symbols-outlined" style="font-size:18px;">download</span> Export My Data
          </a>
          <button type="button" class="btn btn-outline-danger d-flex align-items-center gap-1"
                  onclick="if(confirm('Deactivate your admin account?')) window.location='<?= htmlspecialchars(auth_page_url('logout'), ENT_QUOTES, 'UTF-8') ?>';">
            <span class="material-symbols-outlined" style="font-size:18px;">delete_forever</span> Deactivate Account
          </button>
        </div>
      </div>
    </div>

  </div>
</div>
