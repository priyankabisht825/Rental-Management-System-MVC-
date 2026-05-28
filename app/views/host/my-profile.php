<?php
$profile = $pageData['profile'] ?? [];
$error   = $pageData['error']   ?? '';
$success = $pageData['success'] ?? '';
$defaultPhoto = default_user_avatar_url();
$photo = !empty($profile['avatar_url']) ? $profile['avatar_url'] : (!empty($profile['photo_url']) ? $profile['photo_url'] : $defaultPhoto);
?>

<div class="container py-5" style="max-width:700px;">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-user me-1"></i> My Profile</h2>
        <p class="text-muted">Update your profile — this will appear on the agents page.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES) ?></div>
    <?php endif; ?>

    <div class="glass-card p-4">

        <!-- Profile Photo Preview -->
        <div class="text-center mb-4">
            <img src="<?= htmlspecialchars($photo, ENT_QUOTES) ?>"
                 id="photoPreview"
                 alt="Profile Photo"
                 class="rounded-circle border"
                 style="width:120px;height:120px;object-fit:cover;cursor:pointer;"
                 onclick="document.getElementById('photoFile').click()">
            <p class="text-muted small mt-2">Click on photo to change</p>
        </div>

        <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-profile'), ENT_QUOTES, 'UTF-8') ?>"
              enctype="multipart/form-data">

            <!-- Hidden current photo url -->
            <input type="hidden" name="photo_url" id="photoUrlInput"
                   value="<?= htmlspecialchars($profile['avatar_url'] ?? $profile['photo_url'] ?? '', ENT_QUOTES) ?>">

            <!-- Photo Upload -->
            <div class="mb-3">
                <label class="form-label fw-600">Profile Photo</label>
                <input type="file" name="photo_file" id="photoFile"
                       class="form-control form-control-premium"
                       accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">JPG, PNG, or WEBP — max 2MB</small>
            </div>

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label fw-600">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-premium"
                       value="<?= htmlspecialchars($profile['name'] ?? '', ENT_QUOTES) ?>" required>
            </div>

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label fw-600">Professional Title</label>
                <input type="text" name="title" class="form-control form-control-premium"
                       placeholder="e.g. Senior Real Estate Agent"
                       value="<?= htmlspecialchars($profile['title'] ?? 'Real Estate Agent', ENT_QUOTES) ?>">
            </div>

            <!-- Phone -->
            <div class="mb-3">
                <label class="form-label fw-600">Phone</label>
                <input type="text" name="phone" class="form-control form-control-premium"
                       placeholder="+91 98765 43210"
                       value="<?= htmlspecialchars($profile['phone'] ?? '', ENT_QUOTES) ?>">
            </div>

            <!-- Bio -->
            <div class="mb-4">
                <label class="form-label fw-600">Bio / About</label>
                <textarea name="bio" class="form-control form-control-premium" rows="4"
                          placeholder="Write something about yourself..."><?= htmlspecialchars($profile['bio'] ?? '', ENT_QUOTES) ?></textarea>
            </div>

            <!-- Email (readonly) -->
            <div class="mb-4">
                <label class="form-label fw-600 text-muted">Email (cannot be changed)</label>
                <input type="email" class="form-control form-control-premium bg-light"
                       value="<?= htmlspecialchars($profile['email'] ?? '', ENT_QUOTES) ?>" readonly>
            </div>

            <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                <i class="fas fa-floppy-disk me-2"></i>Save Profile
            </button>
        </form>
    </div>
</div>

<script>
// File select hone par preview update karo
document.getElementById('photoFile').addEventListener('change', function () {
    var file = this.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('photoPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
