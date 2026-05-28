<?php
$a = $pageData;
if (empty($a)) {
    echo '<div class="container py-5 mt-5 text-center"><h2>Agent not found.</h2></div>';
    return;
}

$expertise = is_array($a['expertise']) ? $a['expertise']
    : (json_decode($a['expertise'] ?? '[]', true) ?: []);

$photo = safe_media_url($a['photo_url'] ?? '', default_user_avatar_url());

$assetImage = static function (string $image) use ($imageBase): string {
    if (preg_match('#^https?://#i', $image)) return $image;
    return $imageBase . '/' . ltrim($image, '/');
};
?>

<header class="agent-header mt-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
            <div>
                <nav aria-label="breadcrumb" class="mb-1">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>" class="text-white opacity-75">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= $userPageUrl('agents') ?>" class="text-white opacity-75">Agents</a></li>
                        <li class="breadcrumb-item active text-white"><?= htmlspecialchars($a['name'], ENT_QUOTES) ?></li>
                    </ol>
                </nav>
                <h1 class="fw-bold mb-0"><?= htmlspecialchars($a['name'], ENT_QUOTES) ?></h1>
                <p class="mb-0 opacity-75"><?= htmlspecialchars($a['title'], ENT_QUOTES) ?></p>
            </div>
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold">
                <?= (int)$a['property_count'] ?> Active Listing<?= (int)$a['property_count'] !== 1 ? 's' : '' ?>
            </span>
        </div>
    </div>
</header>

<div class="container py-5">
    <div class="row g-4">

        <!-- ── Left: Profile ── -->
        <div class="col-lg-4">

            <img src="<?= htmlspecialchars($photo, ENT_QUOTES) ?>"
                 class="agent-profile-img mb-3 rounded-circle" style="width:150px;height:150px;object-fit:cover;display:block;margin:0 auto;" alt="">

            <!-- Contact card -->
            <div class="glass-card p-4 mb-4">
                <h5 class="fw-bold mb-4">Contact <?= htmlspecialchars(explode(' ', $a['name'])[0], ENT_QUOTES) ?></h5>

                <?php if (!empty($a['phone'])): ?>
                <div class="contact-badge">
                    <i class="fas fa-phone"></i>
                    <div>
                        <p class="small text-muted mb-0">Mobile</p>
                        <p class="fw-bold mb-0"><?= htmlspecialchars($a['phone'], ENT_QUOTES) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($a['email'])): ?>
                <div class="contact-badge">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <p class="small text-muted mb-0">Email</p>
                        <p class="fw-bold mb-0"><?= htmlspecialchars($a['email'], ENT_QUOTES) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-flex gap-2 mt-4">
                    <?php if (!empty($a['phone'])): ?>
                    <a href="tel:<?= htmlspecialchars($a['phone'], ENT_QUOTES) ?>"
                       class="btn btn-primary-premium w-100 py-3 rounded-pill">
                        <i class="fas fa-phone me-2"></i> Call
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($a['email'])): ?>
                    <a href="mailto:<?= htmlspecialchars($a['email'], ENT_QUOTES) ?>"
                       class="btn btn-outline-primary w-100 py-3 rounded-pill">
                        <i class="fas fa-envelope me-2"></i> Email
                    </a>
                    <?php endif; ?>
                </div>
                <!-- Message Button -->
                <a href="<?= htmlspecialchars($userPageUrl('chat', ['agent_id' => (int) $a['agent_id']]), ENT_QUOTES, 'UTF-8') ?>"
                   class="btn btn-primary w-100 mt-3 rounded-pill py-3"
                   style="background: linear-gradient(135deg,#667eea,#764ba2); border:none;">
                    <i class="fas fa-comment-dots me-2"></i> Send Message
                </a>
            </div>

            <!-- Expertise -->
            <?php if (!empty($expertise)): ?>
            <div class="glass-card p-4 mb-4">
                <h5 class="fw-bold mb-3">Expertise</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($expertise as $tag): ?>
                        <span class="badge bg-light text-dark border p-2">
                            <?= htmlspecialchars($tag, ENT_QUOTES) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Quick Stats</h5>
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <p class="h3 fw-bold text-primary mb-0"><?= (int)$a['property_count'] ?></p>
                        <p class="small text-muted mb-0">Listings</p>
                    </div>
                    <div class="col-6">
                        <p class="h3 fw-bold text-primary mb-0"><?= $a['avg_rating'] > 0 ? $a['avg_rating'] : '—' ?></p>
                        <p class="small text-muted mb-0">Avg. Rating</p>
                    </div>
                    <div class="col-6">
                        <p class="h3 fw-bold text-primary mb-0"><?= (int)$a['review_count'] ?></p>
                        <p class="small text-muted mb-0">Reviews</p>
                    </div>
                    <div class="col-6">
                        <p class="h3 fw-bold text-primary mb-0">5★</p>
                        <p class="small text-muted mb-0">Verified</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ── Right: Content ── -->
        <div class="col-lg-8">

            <!-- Bio -->
            <div class="glass-card p-4 mb-4">
                <h4 class="fw-bold mb-3">About <?= htmlspecialchars(explode(' ', $a['name'])[0], ENT_QUOTES) ?></h4>
                <?php if (!empty($a['bio'])): ?>
                    <?php foreach (explode("\n", trim($a['bio'])) as $para): ?>
                        <?php if (trim($para)): ?>
                            <p class="text-muted lh-lg"><?= htmlspecialchars(trim($para), ENT_QUOTES) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted lh-lg">Experienced real estate professional dedicated to helping clients find their perfect property.</p>
                <?php endif; ?>
            </div>

            <!-- Active Listings -->
            <?php if (!empty($a['properties'])): ?>
            <div>
                <h4 class="fw-bold mb-4">
                    Active Listings
                    <span class="badge bg-primary rounded-pill ms-2"><?= count($a['properties']) ?></span>
                </h4>
                <div class="row g-3">
                    <?php foreach ($a['properties'] as $prop): ?>
                        <?php
                            $propImg  = !empty($prop['image_url']) ? $prop['image_url'] : ($imageBase . '/property1.jpg');
                            $propUrl  = $userPageUrl('property-detail', ['id' => (int) $prop['property_id']]);
                            $badgeClass = 'bg-success'; // Sirf For Rent
                        ?>
                        <div class="col-md-6">
                            <div class="property-card glass-card h-100">
                                <div class="property-image-wrapper">
                                    <img src="<?= htmlspecialchars(preg_match('#^https?://#i', $propImg) ? $propImg : $imageBase . '/' . $propImg, ENT_QUOTES) ?>"
                                         alt="<?= htmlspecialchars($prop['title'], ENT_QUOTES) ?>" loading="lazy">
                                    <span class="badge-float <?= $badgeClass ?> text-white">
                                        <?= htmlspecialchars($prop['listing_status'] ?? 'For Rent', ENT_QUOTES) ?>
                                    </span>
                                </div>
                                <div class="p-3">
                                    <h6 class="fw-bold mb-1">
                                        <a href="<?= htmlspecialchars($propUrl, ENT_QUOTES) ?>"
                                           class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($prop['title'], ENT_QUOTES) ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?= htmlspecialchars($prop['city'] ?? '', ENT_QUOTES) ?>
                                    </p>
                                    <p class="fw-bold text-primary mb-2">
                                        ₹<?= number_format((float)$prop['price_per_night'], 0) ?>
                                        <?= ($prop['listing_status'] ?? '') === 'For Rent' ? '<small class="text-muted fw-normal">/night</small>' : '' ?>
                                    </p>
                                    <div class="d-flex justify-content-between text-muted small">
                                        <span><i class="fas fa-bed me-1"></i> <?= (int)($prop['beds'] ?? 2) ?></span>
                                        <span><i class="fas fa-bath me-1"></i> <?= (int)($prop['baths'] ?? 1) ?></span>
                                        <span><i class="fas fa-vector-square me-1"></i> <?= number_format((int)($prop['area_sqft'] ?? 900)) ?> sqft</span>
                                    </div>
                                    <a href="<?= htmlspecialchars($propUrl, ENT_QUOTES) ?>"
                                       class="btn btn-outline-primary btn-sm w-100 mt-3 rounded-pill">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
                <div class="glass-card p-4 text-center text-muted">
                    <i class="fas fa-home fa-2x mb-2"></i>
                    <p class="mb-0">No active listings at the moment.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
