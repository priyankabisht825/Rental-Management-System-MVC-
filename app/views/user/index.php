<!-- HERO SLIDER -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-inner h-100">
        <?php if (!empty($sliderImages)): ?>
            <?php foreach ($sliderImages as $i => $slide): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> h-100">
                <img src="<?= htmlspecialchars(safe_media_url($slide['image_url'], default_property_image_url(($i % 4) + 1)), ENT_QUOTES, 'UTF-8') ?>" class="d-block w-100" alt="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="hero-overlay">
                    <div class="container">
                        <div class="hero-content">
                            <span class="badge bg-primary mb-3">Featured Property</span>
                            <h1><?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                            <p><i class="fas fa-location-dot me-1"></i> <?= htmlspecialchars($slide['city'], ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($slide['state'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $slide['property_id']]), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-premium btn-primary-premium fs-5">View Details</a>
                                <div class="glass p-2 rounded-3 d-flex align-items-center">
                                    <span class="fs-4 fw-bold text-white ms-2">₹<?= number_format((float)$slide['price_per_night'], 0) ?>/night</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active h-100">
                <img src="<?= htmlspecialchars($imageBase, ENT_QUOTES, 'UTF-8') ?>/slide2.jpg" class="d-block w-100" alt="Premium Villa">
                <div class="hero-overlay">
                    <div class="container">
                        <div class="hero-content">
                            <span class="badge bg-primary mb-3">Featured Property</span>
                            <h1>Luxury Villa in NYC Grand Avenue</h1>
                            <p>Experience the pinnacle of urban living with breathtaking views and premium amenities.</p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-premium btn-primary-premium fs-5">View Details</a>
                                <div class="glass p-2 rounded-3 d-flex align-items-center">
                                    <span class="fs-4 fw-bold text-white ms-2">₹2,500,000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>


<!-- SEARCH BAR -->
<div class="container search-card">
    <div class="glass-card p-3 p-md-4 shadow-lg">
        <form method="GET" action="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1"><i class="fas fa-location-dot me-1"></i> Location</label>
                    <input type="text" name="location" class="form-control form-control-premium" placeholder="City, State...">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1"><i class="fas fa-calendar-days me-1"></i> Check-in</label>
                    <input type="date" name="check_in" id="srch_checkin" class="form-control form-control-premium"
                           min="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1"><i class="fas fa-calendar-days me-1"></i> Check-out</label>
                    <input type="date" name="check_out" id="srch_checkout" class="form-control form-control-premium"
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1"><i class="fas fa-sack-dollar me-1"></i> Max Price</label>
                    <input type="number" name="max_price" class="form-control form-control-premium" placeholder="Any">
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small fw-semibold text-muted mb-1"><i class="fas fa-users me-1"></i> Guests</label>
                    <select name="guests" class="form-select form-control-premium">
                        <option value="">Any</option>
                        <?php foreach ([1,2,3,4,5,6,8,10] as $guestCount): ?>
                            <option value="<?= $guestCount ?>"><?= $guestCount ?><?= $guestCount >= 10 ? '+' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary-premium btn-premium w-100 py-2"><i class="fas fa-magnifying-glass me-1"></i> Search</button>
                </div>
            </div>
        </form>
    </div>
</div>


<!-- WHY CHOOSE US -->
<section class="py-5 mt-4" style="background:var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose RealSpaces?</h2>
            <p class="text-muted">Everything you need for the perfect stay</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['<i class="fas fa-trophy me-1"></i>', 'Verified Properties', 'Every listing is personally reviewed and verified by our team.'],
                ['<i class="fas fa-lock me-1"></i>', 'Secure Booking',      'End-to-end encrypted payments and booking protection.'],
                ['<i class="fas fa-star me-1"></i>', 'Top-Rated Hosts',     'Only the best-rated hosts make it to our platform.'],
                ['<i class="fas fa-comments me-1"></i>', '24/7 Support',        'Round-the-clock help for guests and hosts alike.'],
            ];
            foreach ($features as [$icon, $title, $desc]):
            ?>
            <div class="col-6 col-md-3">
                <div class="featured-icon-box text-center shadow-sm">
                    <div class="icon-circle mx-auto"><?= $icon ?></div>
                    <h6 class="fw-bold mb-2"><?= $title ?></h6>
                    <p class="text-muted small mb-0"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- DESTINATIONS -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Popular Destinations</h2>
                <p class="text-muted mb-0">Explore properties by location</p>
            </div>
            <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-outline-primary btn-sm rounded-pill px-3">View All</a>
        </div>
        <div class="row g-4">
            <?php if (!empty($destinations)): ?>
                <?php foreach ($destinations as $dest): ?>
                <div class="col-6 col-md-3">
                    <a href="<?= htmlspecialchars($userPageUrl('grid-listing', ['location' => $dest['city']]), ENT_QUOTES, 'UTF-8') ?>"
                       class="text-decoration-none">
                        <div class="glass-card text-center p-4 h-100">
                            <div class="mb-2" style="font-size:2.5rem;"><i class="fas fa-city me-1"></i>️</div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($dest['city']) ?></h5>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($dest['state']) ?></p>
                            <span class="badge rounded-pill" style="background:rgba(99,102,241,.1);color:#6366f1;">
                                <?= (int)$dest['property_count'] ?> <?= $dest['property_count'] == 1 ? 'Property' : 'Properties' ?>
                            </span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-4">No destinations found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- RECENTLY LISTED PROPERTIES -->
<section class="py-5" style="background:var(--light-bg);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Recently Listed</h2>
                <p class="text-muted mb-0">Newest premium properties</p>
            </div>
            <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-outline-primary btn-sm rounded-pill px-3">See All</a>
        </div>
        <div class="row g-4">
            <?php if (!empty($recentProperties)): ?>
                <?php foreach ($recentProperties as $prop): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="property-card card shadow-sm h-100">
                        <div class="property-image-wrapper">
                            <?php if (!empty($prop['image_url'])): ?>
                                <img src="<?= htmlspecialchars(safe_media_url($prop['image_url'], default_property_image_url((($prop['property_id'] ?? 1) % 10) + 1))) ?>"
                                     alt="<?= htmlspecialchars($prop['title']) ?>">
                            <?php else: ?>
                                <div class="bg-secondary d-flex align-items-center justify-content-center h-100">
                                    <span class="text-white fs-1"><i class="fas fa-house me-1"></i></span>
                                </div>
                            <?php endif; ?>
                            <span class="badge-float bg-white text-dark shadow-sm fw-bold">
                                ₹<?= number_format((float)$prop['price_per_night'], 0) ?>/night
                            </span>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($prop['title']) ?></h6>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-location-dot me-1"></i> <?= htmlspecialchars($prop['city']) ?>, <?= htmlspecialchars($prop['state']) ?>
                            </p>
                            <?php if ((int)$prop['review_count'] > 0): ?>
                            <div class="d-flex align-items-center gap-1">
                                <span class="text-warning">★</span>
                                <span class="fw-semibold small"><?= number_format((float)$prop['avg_rating'], 1) ?></span>
                                <span class="text-muted small">(<?= (int)$prop['review_count'] ?>)</span>
                            </div>
                            <?php else: ?>
                            <span class="text-muted small">New listing</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white border-0 px-3 pb-3 pt-0">
                            <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $prop['property_id']]), ENT_QUOTES, 'UTF-8') ?>"
                               class="btn btn-primary-premium btn-premium w-100 btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-4">No properties found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>




<script>
// Home search: check-in select hone par check-out min auto-set
(function () {
    var ci = document.getElementById("srch_checkin");
    var co = document.getElementById("srch_checkout");
    if (!ci || !co) return;

    ci.addEventListener("change", function () {
        if (!this.value) return;
        var next = new Date(this.value);
        next.setDate(next.getDate() + 1);
        var minDate = next.toISOString().split("T")[0];
        co.min = minDate;
        if (co.value && co.value <= this.value) {
            co.value = minDate;
        }
    });
})();
</script>
