<?php
$profile = $pageData['profile'] ?? [];
$error = $pageData['error'] ?? '';
$success = $pageData['success'] ?? '';
$defaultPhoto = default_user_avatar_url();
$photo = !empty($profile['avatar_url']) ? $profile['avatar_url'] : $defaultPhoto;
$photoWithVersion = $photo;
if ($photo !== $defaultPhoto) {
    $photoWithVersion .= (str_contains($photo, '?') ? '&' : '?') . 'v=' . time();
}
$idProofImage = trim((string) ($profile['id_proof_image'] ?? ''));
$idProofPreview = $idProofImage !== '' ? URLROOT . '/' . ltrim($idProofImage, '/') : '';
?>

<div class="container py-5 mt-5" style="max-width: 900px;">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-user-gear me-2"></i>My Profile</h2>
        <p class="text-muted mb-0">Yahan se aap apni registration details baad me bhi update kar sakte hain.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="glass-card p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center">
                <img
                    src="<?= htmlspecialchars($photoWithVersion, ENT_QUOTES, 'UTF-8') ?>"
                    id="profileCardPhoto"
                    alt="Current profile photo"
                    class="rounded-circle border shadow-sm"
                    style="width:104px;height:104px;object-fit:cover;"
                >
            </div>
            <div class="col">
                <span class="badge rounded-pill text-bg-light border mb-2">Current Profile</span>
                <h4 class="fw-bold mb-1" id="profileCardName"><?= htmlspecialchars($profile['name'] ?? 'Your Name', ENT_QUOTES, 'UTF-8') ?></h4>
                <p class="text-muted mb-2" id="profileCardEmail"><?= htmlspecialchars($profile['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="px-3 py-2 rounded-pill bg-light border small" id="profileCardPhone">
                        <i class="fas fa-phone me-2 text-primary"></i><?= htmlspecialchars(($profile['phone'] ?? '') !== '' ? $profile['phone'] : 'Mobile not added', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span class="px-3 py-2 rounded-pill bg-light border small" id="profileCardGender">
                        <i class="fas fa-venus-mars me-2 text-primary"></i><?= htmlspecialchars(ucfirst((string) ($profile['gender'] ?? 'Not set')), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
                <div class="small text-muted" id="profileCardAddress">
                    <?= htmlspecialchars(trim(implode(', ', array_filter([
                        $profile['address_line'] ?? '',
                        $profile['city'] ?? '',
                        $profile['state'] ?? '',
                        $profile['country'] ?? '',
                        $profile['pincode'] ?? '',
                    ]))) ?: 'Address not added', ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card p-4 p-md-5">
        <div class="text-center mb-4">
            <img
                src="<?= htmlspecialchars($photoWithVersion, ENT_QUOTES, 'UTF-8') ?>"
                id="profilePhotoPreview"
                alt="Profile photo"
                class="rounded-circle border shadow-sm"
                style="width:120px;height:120px;object-fit:cover;cursor:pointer;"
                onclick="document.getElementById('profilePhotoInput').click()"
            >
            <p class="text-muted small mt-2 mb-0">Click the image to change your photo.</p>
        </div>

        <form method="POST" action="<?= htmlspecialchars($userPageUrl('my-profile'), ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data">
            <input type="hidden" name="avatar_url" value="<?= htmlspecialchars($profile['avatar_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="current_id_proof_image" value="<?= htmlspecialchars($profile['id_proof_image'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="small text-muted mb-3">Basic Guest Details</div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Full Name</label>
                    <input type="text" name="name" id="profileNameInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Mobile Number</label>
                    <input type="text" name="phone" id="profilePhoneInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="+91 98765 43210" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Email Address</label>
                    <input type="email" name="email" id="profileEmailInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Profile Photo</label>
                    <input type="file" name="profile_photo" id="profilePhotoInput" class="form-control form-control-premium" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPG, PNG, or WEBP. Maximum 2MB.</div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-600">Gender</label>
                    <select name="gender" id="profileGenderInput" class="form-select form-control-premium" required>
                        <option value="">Select gender</option>
                        <option value="male" <?= ($profile['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= ($profile['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                        <option value="other" <?= ($profile['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['date_of_birth'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="small text-muted mb-3">Identity Verification</div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">ID Proof Type</label>
                    <select name="id_proof_type" class="form-select form-control-premium" required>
                        <option value="">Select ID proof</option>
                        <option value="aadhaar" <?= ($profile['id_proof_type'] ?? '') === 'aadhaar' ? 'selected' : '' ?>>Aadhaar</option>
                        <option value="passport" <?= ($profile['id_proof_type'] ?? '') === 'passport' ? 'selected' : '' ?>>Passport</option>
                        <option value="driving_license" <?= ($profile['id_proof_type'] ?? '') === 'driving_license' ? 'selected' : '' ?>>Driving License</option>
                        <option value="voter_id" <?= ($profile['id_proof_type'] ?? '') === 'voter_id' ? 'selected' : '' ?>>Voter ID</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">ID Proof Number</label>
                    <input type="text" name="id_proof_number" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['id_proof_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-600">ID Proof Image</label>
                <input type="file" name="id_proof_image" id="idProofInput" class="form-control form-control-premium" accept="image/jpeg,image/png,image/webp">
                <div class="form-text">Upload a new image only if you want to replace the current one. Maximum 5MB.</div>
            </div>

            <?php if ($idProofPreview !== ''): ?>
                <div class="mb-4">
                    <div class="small text-muted mb-2">Current ID Proof Preview</div>
                    <img
                        src="<?= htmlspecialchars($idProofPreview . '?v=' . time(), ENT_QUOTES, 'UTF-8') ?>"
                        id="idProofPreview"
                        alt="Current ID proof"
                        class="rounded-4 border shadow-sm"
                        style="width:100%;max-width:260px;height:180px;object-fit:cover;"
                    >
                </div>
            <?php else: ?>
                <img src="" id="idProofPreview" alt="ID proof preview" class="rounded-4 border shadow-sm d-none" style="width:100%;max-width:260px;height:180px;object-fit:cover;">
            <?php endif; ?>

            <div class="small text-muted mb-3">Address Details</div>
            <div class="mb-3">
                <label class="form-label fw-600">Permanent Address</label>
                <textarea name="address_line" id="profileAddressInput" class="form-control form-control-premium" rows="3" required><?= htmlspecialchars($profile['address_line'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">City</label>
                    <input type="text" name="city" id="profileCityInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['city'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">State</label>
                    <input type="text" name="state" id="profileStateInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['state'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-600">Country</label>
                    <input type="text" name="country" id="profileCountryInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['country'] ?? 'India', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-600">Pincode</label>
                    <input type="text" name="pincode" id="profilePincodeInput" class="form-control form-control-premium" value="<?= htmlspecialchars($profile['pincode'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                <i class="fas fa-floppy-disk me-2"></i>Save Changes
            </button>
        </form>
    </div>
</div>

<script>
var profilePhotoInput = document.getElementById('profilePhotoInput');
var profilePhotoPreview = document.getElementById('profilePhotoPreview');
var profileCardPhoto = document.getElementById('profileCardPhoto');
var profileNameInput = document.getElementById('profileNameInput');
var profilePhoneInput = document.getElementById('profilePhoneInput');
var profileEmailInput = document.getElementById('profileEmailInput');
var profileGenderInput = document.getElementById('profileGenderInput');
var profileAddressInput = document.getElementById('profileAddressInput');
var profileCityInput = document.getElementById('profileCityInput');
var profileStateInput = document.getElementById('profileStateInput');
var profileCountryInput = document.getElementById('profileCountryInput');
var profilePincodeInput = document.getElementById('profilePincodeInput');
var profileCardName = document.getElementById('profileCardName');
var profileCardPhone = document.getElementById('profileCardPhone');
var profileCardEmail = document.getElementById('profileCardEmail');
var profileCardGender = document.getElementById('profileCardGender');
var profileCardAddress = document.getElementById('profileCardAddress');
var idProofInput = document.getElementById('idProofInput');
var idProofPreview = document.getElementById('idProofPreview');

function updateAddressPreview() {
    var parts = [
        profileAddressInput.value.trim(),
        profileCityInput.value.trim(),
        profileStateInput.value.trim(),
        profileCountryInput.value.trim(),
        profilePincodeInput.value.trim()
    ].filter(Boolean);
    profileCardAddress.textContent = parts.length ? parts.join(', ') : 'Address not added';
}

profilePhotoInput.addEventListener('change', function () {
    var file = this.files[0];
    if (!file) {
        return;
    }

    var reader = new FileReader();
    reader.onload = function (event) {
        profilePhotoPreview.src = event.target.result;
        profileCardPhoto.src = event.target.result;
    };
    reader.readAsDataURL(file);
});

idProofInput.addEventListener('change', function () {
    var file = this.files[0];
    if (!file) {
        return;
    }

    var reader = new FileReader();
    reader.onload = function (event) {
        idProofPreview.src = event.target.result;
        idProofPreview.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});

profileNameInput.addEventListener('input', function () {
    profileCardName.textContent = this.value.trim() || 'Your Name';
});

profilePhoneInput.addEventListener('input', function () {
    profileCardPhone.innerHTML = '<i class="fas fa-phone me-2 text-primary"></i>' + (this.value.trim() || 'Mobile not added');
});

profileEmailInput.addEventListener('input', function () {
    profileCardEmail.textContent = this.value.trim();
});

profileGenderInput.addEventListener('change', function () {
    var value = this.value ? this.value.charAt(0).toUpperCase() + this.value.slice(1) : 'Not set';
    profileCardGender.innerHTML = '<i class="fas fa-venus-mars me-2 text-primary"></i>' + value;
});

[profileAddressInput, profileCityInput, profileStateInput, profileCountryInput, profilePincodeInput].forEach(function (field) {
    field.addEventListener('input', updateAddressPreview);
});
</script>
