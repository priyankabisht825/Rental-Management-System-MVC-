<?php
$tab = $tab ?? 'register';
$formData = $formData ?? [];
$isHostFlow = $isHostFlow ?? !empty($_GET['host']);
$captchaImage = $captchaImage ?? '';
?>
<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="auth-card glass">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block auth-image">
                            <div class="h-100 w-100 d-flex flex-column justify-content-end p-5 text-white" style="background: linear-gradient(to top, rgba(15, 23, 42, 0.8), transparent);">
                                <h2 class="fw-bold">Join Our Community</h2>
                                <p class="mb-0 opacity-75">Connect with the best agents and find your perfect home today.</p>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5">
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                    <?= htmlspecialchars($error, ENT_QUOTES) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($success)): ?>
                                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                    <?= htmlspecialchars($success, ENT_QUOTES) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <ul class="nav nav-tabs nav-tabs-premium" id="authTabs" role="tablist">
                                <li class="nav-item w-50" role="presentation">
                                    <button class="nav-link w-100 <?= $tab === 'login' ? 'active' : '' ?>"
                                        id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button">Login</button>
                                </li>
                                <li class="nav-item w-50" role="presentation">
                                    <button class="nav-link w-100 <?= $tab === 'register' ? 'active' : '' ?>"
                                        id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button">Register</button>
                                </li>
                            </ul>

                            <?php if ($isHostFlow): ?>
                                <div class="d-flex align-items-center gap-2 px-4 py-3 mb-0" style="background:linear-gradient(90deg,#e0f2fe,#f0fdf4);border-bottom:1px solid #bae6fd;">
                                    <span style="font-size:1.6rem;"><i class="fas fa-house me-1"></i></span>
                                    <div>
                                        <strong class="text-primary">Become a Host</strong>
                                        <span class="text-muted small d-block">Login or Register to continue your host application</span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="tab-content" id="authTabsContent">
                                <div class="tab-pane fade <?= $tab === 'login' ? 'show active' : '' ?>" id="login" role="tabpanel">
                                    <h3 class="fw-bold mb-4 mt-3"><?= $isHostFlow ? '<i class="fas fa-house me-1"></i> Login as Host' : 'Welcome Back!' ?></h3>
                                    <form method="POST" action="<?= htmlspecialchars($userPageUrl('login', $isHostFlow ? ['host' => 1] : []), ENT_QUOTES, 'UTF-8') ?>" class="needs-validation" novalidate>
                                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="return_property_id" value="<?= (int)($_GET['return_property_id'] ?? 0) ?>">

                                        <div class="mb-3">
                                            <label class="form-label fw-600">Email Address</label>
                                            <input type="email" name="email" class="form-control form-control-premium"
                                                placeholder="name@example.com"
                                                value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES) ?>" required>
                                            <div class="invalid-feedback">Please enter a valid email.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Password</label>
                                            <input type="password" name="password" class="form-control form-control-premium"
                                                placeholder="Password" required>
                                            <div class="invalid-feedback">Please enter your password.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Captcha</label>
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <div class="bg-white border rounded-3 px-2 py-1 flex-grow-1 text-center" style="min-height:82px;">
                                                    <img src="<?= htmlspecialchars($captchaImage, ENT_QUOTES, 'UTF-8') ?>" alt="Captcha code" style="max-width:100%;height:68px;object-fit:cover;">
                                                </div>
                                                <button type="button" class="btn btn-outline-secondary rounded-3 px-3 py-3" onclick="refreshCaptcha()" title="Refresh captcha">
                                                    <i class="fas fa-rotate-right"></i>
                                                </button>
                                            </div>
                                            <input type="text" name="captcha_answer" class="form-control form-control-premium"
                                                autocomplete="off" autocapitalize="characters" placeholder="Enter captcha" required>
                                            <div class="invalid-feedback">Please solve the captcha.</div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                                <label class="form-check-label" for="rememberMe">Remember me</label>
                                            </div>
                                            <a href="<?= htmlspecialchars($userPageUrl('forgot-password'), ENT_QUOTES, 'UTF-8') ?>"
                                                class="text-primary text-decoration-none small fw-600">Forgot Password?</a>
                                        </div>
                                        <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">Login to Account</button>
                                    </form>
                                </div>

                                <div class="tab-pane fade <?= $tab === 'register' ? 'show active' : '' ?>" id="register" role="tabpanel">
                                    <h3 class="fw-bold mb-4 mt-3"><?= $isHostFlow ? '<i class="fas fa-house me-1"></i> Register as Host' : 'Create Account' ?></h3>
                                    <form method="POST" action="<?= htmlspecialchars($userPageUrl('register'), ENT_QUOTES, 'UTF-8') ?>" class="needs-validation" novalidate enctype="multipart/form-data">
                                        <?php if ($isHostFlow): ?>
                                        <input type="hidden" name="is_host_flow" value="1">
                                        <?php endif; ?>

                                        <div class="small text-muted mb-3">Basic Guest Details</div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Full Name</label>
                                                <input type="text" name="name" class="form-control form-control-premium" placeholder="John Doe"
                                                    value="<?= htmlspecialchars($formData['name'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Mobile Number</label>
                                                <input type="tel" name="phone" class="form-control form-control-premium" placeholder="+91 98765 43210"
                                                    value="<?= htmlspecialchars($formData['phone'] ?? '', ENT_QUOTES) ?>" required pattern="[0-9+\s\-]{8,15}">
                                                <div class="invalid-feedback">Valid phone number required.</div>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Email ID</label>
                                                <input type="email" name="email" class="form-control form-control-premium" placeholder="name@example.com"
                                                    value="<?= htmlspecialchars($formData['email'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Please enter a valid email.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Profile Photo</label>
                                                <input type="file" name="profile_photo" class="form-control form-control-premium"
                                                    accept="image/jpeg,image/png,image/webp">
                                                <div class="form-text">Optional. JPG, PNG, or WEBP up to 2MB.</div>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Gender</label>
                                                <select name="gender" class="form-select form-control-premium" required>
                                                    <option value="">Select gender</option>
                                                    <option value="male" <?= ($formData['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                                                    <option value="female" <?= ($formData['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                                                    <option value="other" <?= ($formData['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                                                </select>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Date of Birth / Age</label>
                                                <input type="date" name="date_of_birth" class="form-control form-control-premium"
                                                    value="<?= htmlspecialchars($formData['date_of_birth'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Password</label>
                                                <input type="password" name="password" class="form-control form-control-premium" placeholder="Password" required minlength="8">
                                                <div class="invalid-feedback">Min 8 characters.</div>
                                            </div>
                                        </div>

                                        <div class="small text-muted mb-3 mt-4">Identity Verification</div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">ID Proof Type</label>
                                                <select name="id_proof_type" class="form-select form-control-premium" required>
                                                    <option value="">Select ID proof</option>
                                                    <option value="aadhaar" <?= ($formData['id_proof_type'] ?? '') === 'aadhaar' ? 'selected' : '' ?>>Aadhaar</option>
                                                    <option value="passport" <?= ($formData['id_proof_type'] ?? '') === 'passport' ? 'selected' : '' ?>>Passport</option>
                                                    <option value="driving_license" <?= ($formData['id_proof_type'] ?? '') === 'driving_license' ? 'selected' : '' ?>>Driving License</option>
                                                    <option value="voter_id" <?= ($formData['id_proof_type'] ?? '') === 'voter_id' ? 'selected' : '' ?>>Voter ID</option>
                                                </select>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">ID Number</label>
                                                <input type="text" name="id_proof_number" class="form-control form-control-premium" placeholder="Enter ID number"
                                                    value="<?= htmlspecialchars($formData['id_proof_number'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">ID Proof Upload/Image</label>
                                            <input type="file" name="id_proof_image" class="form-control form-control-premium" accept="image/jpeg,image/png,image/webp" required>
                                            <div class="form-text">Upload JPG, PNG, or WEBP. Max 5MB.</div>
                                            <div class="invalid-feedback">Required.</div>
                                        </div>

                                        <div class="small text-muted mb-3 mt-4">Address Details</div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Permanent Address</label>
                                            <textarea name="address_line" class="form-control form-control-premium" rows="3" placeholder="House no, street, area" required><?= htmlspecialchars($formData['address_line'] ?? '', ENT_QUOTES) ?></textarea>
                                            <div class="invalid-feedback">Required.</div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">City</label>
                                                <input type="text" name="city" class="form-control form-control-premium"
                                                    value="<?= htmlspecialchars($formData['city'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">State</label>
                                                <input type="text" name="state" class="form-control form-control-premium"
                                                    value="<?= htmlspecialchars($formData['state'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-4">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Country</label>
                                                <input type="text" name="country" class="form-control form-control-premium"
                                                    value="<?= htmlspecialchars($formData['country'] ?? 'India', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Pincode</label>
                                                <input type="text" name="pincode" class="form-control form-control-premium"
                                                    value="<?= htmlspecialchars($formData['pincode'] ?? '', ENT_QUOTES) ?>" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">Create Free Account</button>
                                        <p class="text-center text-muted small mt-4">By signing up, you agree to our
                                            <a href="#" class="text-decoration-none">Terms</a> and
                                            <a href="#" class="text-decoration-none">Privacy Policy</a>.
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    "use strict";
    var forms = document.querySelectorAll(".needs-validation");
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add("was-validated");
        }, false);
    });
})();

function refreshCaptcha() {
    var url = new URL(window.location.href);
    url.searchParams.set('captcha_refresh', '1');
    window.location.href = url.toString();
}
</script>
