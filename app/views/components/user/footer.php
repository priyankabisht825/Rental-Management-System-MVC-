<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-4"><span class="text-primary">Real</span>Spaces</h4>
                <p class="text-white-50">Providing the most premium real estate experience since 2014. We help you find not just a house, but a home.</p>
                <div class="d-flex gap-3 fs-5">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                       class="text-white-50 hover-primary" aria-label="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer"
                       class="text-white-50 hover-primary" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer"
                       class="text-white-50 hover-primary" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer"
                       class="text-white-50 hover-primary" aria-label="LinkedIn">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4">Quick Links</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('home'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('about'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Properties</a></li>
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('agents'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Our Agents</a></li>
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('pricing'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Pricing</a></li>
                    <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('contact'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4">Account</h5>
                <ul class="list-unstyled text-white-50">
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">My Bookings</a></li>
                        <?php if (($_SESSION['host_status'] ?? '') === 'approved'): ?>
                        <li class="mb-2"><a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">My Properties</a></li>
                        <li class="mb-2"><a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">List Property</a></li>
                        <?php else: ?>
                        <li class="mb-2"><a href="<?= htmlspecialchars($hostPageUrl('become-host'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Become a Host</a></li>
                        <?php endif; ?>
                        <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('logout'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Logout</a></li>
                    <?php else: ?>
                        <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('login'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Login</a></li>
                        <li class="mb-2"><a href="<?= htmlspecialchars($userPageUrl('register'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Register</a></li>
                        <li class="mb-2"><a href="<?= htmlspecialchars($hostPageUrl('become-host'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Become a Host</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4">Newsletter</h5>
                <p class="text-white-50">Stay updated with our latest properties and news.</p>
                <form class="input-group mb-3" onsubmit="handleNewsletter(event)">
                    <input type="email" id="newsletterEmail"
                           class="form-control bg-dark border-secondary text-white"
                           placeholder="Email address" required>
                    <button class="btn btn-primary" type="submit">Join</button>
                </form>
                <div id="newsletterMsg" class="small" style="display:none;"></div>
                <hr class="border-secondary mt-4">
                <p class="text-white-50 mb-1"><i class="fas fa-map-marker-alt me-2 text-primary"></i>45 Shastri Nagar, Meerut, Uttar Pradesh 250004</p>
                <p class="text-white-50 mb-1"><i class="fas fa-phone me-2 text-primary"></i>+91 98765 43210</p>
                <p class="text-white-50 mb-0"><i class="fas fa-envelope me-2 text-primary"></i>
                    <a href="mailto:support@realspaces.com" class="text-reset text-decoration-none">support@realspaces.com</a>
                </p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-white-50 small mt-4 gap-2">
            <p class="mb-0">&copy; <?= date('Y') ?> RealSpaces. All rights reserved.</p>
            <div class="d-flex gap-3">
                <a href="<?= htmlspecialchars($userPageUrl('about'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">About</a>
                <a href="<?= htmlspecialchars($userPageUrl('contact'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Contact</a>
                <a href="<?= htmlspecialchars($userPageUrl('pricing'), ENT_QUOTES, 'UTF-8') ?>" class="text-reset text-decoration-none">Pricing</a>
            </div>
        </div>
    </div>
</footer>

<script>
function handleNewsletter(e) {
    e.preventDefault();
    var email = document.getElementById('newsletterEmail').value.trim();
    var msg   = document.getElementById('newsletterMsg');
    if (!email) return;
    msg.style.display = 'block';
    msg.style.color   = '#22c55e';
    msg.textContent   = '✓ Thank you! You\'ve been subscribed with ' + email;
    document.getElementById('newsletterEmail').value = '';
    setTimeout(function () { msg.style.display = 'none'; }, 4000);
}
</script>
