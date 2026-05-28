<div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="auth-card glass">
                        <div class="row g-0">
                            <!-- Left: Image (Hidden on mobile) -->
                            <div class="col-md-5 d-none d-md-block auth-image">
                                <div class="h-100 w-100 d-flex flex-column justify-content-end p-5 text-white" style="background: linear-gradient(to top, rgba(15, 23, 42, 0.8), transparent);">
                                    <h2 class="fw-bold">Join Our Community</h2>
                                    <p class="mb-0 opacity-75">Connect with the best agents and find your perfect home today.</p>
                                </div>
                            </div>

                            <!-- Right: Register Form -->
                            <div class="col-md-7 p-4 p-lg-5">
                                <ul class="nav nav-tabs nav-tabs-premium" id="authTabs" role="tablist">
                                    <li class="nav-item w-50" role="presentation">
                                        <a class="nav-link w-100 text-center" href="<?= htmlspecialchars($userPageUrl('login'), ENT_QUOTES, 'UTF-8') ?>">Login</a>
                                    </li>
                                    <li class="nav-item w-50" role="presentation">
                                        <button class="nav-link active w-100" type="button">Register</button>
                                    </li>
                                </ul>

                                <div class="mt-4">
                                    <h3 class="fw-bold mb-4">Create Account</h3>
                                    <form class="needs-validation" method="POST" action="<?= htmlspecialchars($userPageUrl('register'), ENT_QUOTES, 'UTF-8') ?>" novalidate enctype="multipart/form-data">
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Full Name</label>
                                                <input type="text" name="name" class="form-control form-control-premium" placeholder="John Doe" required>
                                                <div class="invalid-feedback">Required.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Phone</label>
                                                <input type="tel" name="phone" class="form-control form-control-premium" placeholder="+91...">
                                            </div>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-sm-6">
                                            <label class="form-label fw-600">Email Address</label>
                                            <input type="email" name="email" class="form-control form-control-premium" placeholder="name@example.com" required>
                                            <div class="invalid-feedback">Please enter a valid email.</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label class="form-label fw-600">Profile Photo</label>
                                                <input type="file" name="profile_photo" class="form-control form-control-premium" accept="image/jpeg,image/png,image/webp">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-600">Password</label>
                                            <input type="password" name="password" class="form-control form-control-premium" placeholder="••••••••" required minlength="8">
                                            <div class="invalid-feedback">Min 8 characters.</div>
                                        </div>
                                        <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">Create Free Account</button>
                                        <p class="text-center text-muted small mt-4">By signing up, you agree to our <a href="#" class="text-decoration-none">Terms</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>.</p>
                                    </form>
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
</script>
