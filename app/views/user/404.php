<div class="error-container">
        <div class="glass-card p-5 max-w-lg shadow-xl" style="max-width: 600px;">
            <div class="error-code">404</div>
            <h1 class="fw-bold mb-3">Page Not Found</h1>
            <p class="text-muted mb-5 fs-5">Oops! The space you're looking for doesn't exist or has been moved to another location.</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="<?= htmlspecialchars($userPageUrl('home'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-premium btn-primary-premium px-5 py-3 rounded-pill">Return Home</a>
                <a href="<?= htmlspecialchars($userPageUrl('contact'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary px-5 py-3 rounded-pill">Contact Support</a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
