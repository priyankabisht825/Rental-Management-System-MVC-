<?php
// $pageData is the fully-hydrated property array from PropertyModel::detail()
$p = $pageData;

if (empty($p)) {
    echo '<div class="container py-5 mt-5 text-center"><h2>Property not found.</h2></div>';
    return;
}

$assetImage = static function (string $image) use ($imageBase): string {
    if (preg_match('#^https?://#i', $image)) return $image;
    return $imageBase . '/' . ltrim($image, '/');
};

$fallbackImages = ['property1.jpg','property2.jpg','property3.jpg','property4.jpg'];
$images = !empty($p['images']) ? $p['images'] : $fallbackImages;
$mainImage = $images[0] ?? 'property1.jpg';

$amenityIconMap = [
    'Pool'             => 'fa-swimming-pool',
    'WiFi'             => 'fa-wifi',
    'Air Conditioning' => 'fa-snowflake',
    'Heating'          => 'fa-fire',
    'Security'         => 'fa-camera',
    'Parking'          => 'fa-car',
    'Gym'              => 'fa-dumbbell',
    'Cable TV'         => 'fa-tv',
    'Concierge'        => 'fa-bell-concierge',
    'Smart Home'       => 'fa-house-signal',
    'Garden'           => 'fa-seedling',
    'Fireplace'        => 'fa-fire-flame-curved',
    'Doorman'          => 'fa-user-shield',
];

$statusBadge = 'bg-success'; // Sirf For Rent hai
$agentPhoto  = !empty($p['agent_photo']) ? $p['agent_photo'] : $imageBase . '/agent4.jpg';
$mapQuery    = urlencode(trim($p['city'] . ', ' . $p['state'] . ', ' . $p['country']));
$listingUrl  = $userPageUrl('grid-listing');
$currentPropertyUrl = $userPageUrl('property-detail', ['id' => (int) $p['id']]);
$loginToBookUrl = $userPageUrl('login', [
    'return_property_id' => (int) $p['id'],
    'redirect' => $currentPropertyUrl,
]);
$isWishlisted = !empty($p['is_wishlisted']);
$wishlistUrl = $userPageUrl('toggle-wishlist', [
    'id' => (int) $p['id'],
    'return' => $currentPropertyUrl,
]);

// Booked ranges — JSON for JS calendar
$bookedRanges = $p['booked_ranges'] ?? [];
$bookedJson   = json_encode(array_map(fn($r) => [
    'from' => $r['check_in'],
    'to'   => $r['check_out'],
], $bookedRanges));
?>

<div class="container py-5 mt-3">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= $listingUrl ?>">Properties</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($p['title'], ENT_QUOTES) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- ── Left: Property Info ── -->
        <div class="col-lg-8">

            <!-- Gallery -->
            <div class="property-gallery-main mb-2">
                <img src="<?= htmlspecialchars($assetImage($mainImage), ENT_QUOTES) ?>"
                     id="mainImage" alt="<?= htmlspecialchars($p['title'], ENT_QUOTES) ?>">
            </div>
            <?php if (count($images) > 1): ?>
            <div class="thumb-scroll mb-4">
                <?php foreach ($images as $idx => $img): ?>
                    <img src="<?= htmlspecialchars($assetImage($img), ENT_QUOTES) ?>"
                         class="<?= $idx === 0 ? 'active' : '' ?>"
                         onclick="changeImage(this.src, this)"
                         alt="View <?= $idx + 1 ?>" loading="lazy">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Title & Price -->
            <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                <div>
                    <h1 class="fw-bold mb-1"><?= htmlspecialchars($p['title'], ENT_QUOTES) ?></h1>
                    <p class="text-muted">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <?= htmlspecialchars($p['location'], ENT_QUOTES) ?>
                        <?php if ($p['pincode']): ?>
                            &nbsp;<?= htmlspecialchars($p['pincode'], ENT_QUOTES) ?>
                        <?php endif; ?>
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($p['type'], ENT_QUOTES) ?></span>
                        <?php if ($p['avg_rating'] > 0): ?>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-star me-1"></i>
                                <?= $p['avg_rating'] ?> (<?= $p['review_count'] ?> reviews)
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="text-end">
                    <p class="h2 fw-bold text-primary mb-0"><?= htmlspecialchars($p['price'], ENT_QUOTES) ?></p>
                    <?php if ($p['status'] === 'For Rent'): ?><small class="text-muted">/ night</small><?php endif; ?>
                    <br>
                    <span class="badge <?= $statusBadge ?>"><?= htmlspecialchars($p['status'], ENT_QUOTES) ?></span>
                    <a href="<?= htmlspecialchars($wishlistUrl, ENT_QUOTES) ?>"
                       class="btn <?= $isWishlisted ? 'btn-danger' : 'btn-outline-danger' ?> btn-sm rounded-pill mt-2">
                        <i class="<?= $isWishlisted ? 'fa-solid' : 'fa-regular' ?> fa-heart me-1"></i>
                        <?= $isWishlisted ? 'Saved' : 'Save' ?>
                    </a>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="glass-card p-4 mb-5">
                <div class="row text-center g-3">
                    <div class="col-3 border-end">
                        <p class="small text-muted mb-1">Area</p>
                        <p class="fw-bold mb-0"><?= htmlspecialchars($p['area'], ENT_QUOTES) ?></p>
                    </div>
                    <div class="col-3 border-end">
                        <p class="small text-muted mb-1">Beds</p>
                        <p class="fw-bold mb-0"><?= $p['beds'] ?> Bedroom<?= $p['beds'] !== 1 ? 's' : '' ?></p>
                    </div>
                    <div class="col-3 border-end">
                        <p class="small text-muted mb-1">Baths</p>
                        <p class="fw-bold mb-0"><?= $p['baths'] ?> Bath<?= $p['baths'] !== 1 ? 's' : '' ?></p>
                    </div>
                    <div class="col-3">
                        <p class="small text-muted mb-1">Type</p>
                        <p class="fw-bold mb-0"><?= htmlspecialchars($p['type'], ENT_QUOTES) ?></p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-5">
                <h4 class="fw-bold mb-3">Description</h4>
                <?php if (!empty($p['description'])): ?>
                    <?php foreach (explode("\n", trim($p['description'])) as $para): ?>
                        <?php if (trim($para)): ?>
                            <p class="text-muted lh-lg"><?= htmlspecialchars(trim($para), ENT_QUOTES) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted lh-lg">
                        This premium <?= strtolower(htmlspecialchars($p['type'], ENT_QUOTES)) ?> is located in
                        <?= htmlspecialchars($p['location'], ENT_QUOTES) ?> and offers an exceptional stay at
                        <?= htmlspecialchars($p['price'], ENT_QUOTES) ?> per night. Curated by Real Spaces for the
                        discerning traveller.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Amenities -->
            <?php if (!empty($p['amenities'])): ?>
            <div class="mb-5">
                <h4 class="fw-bold mb-4">Amenities</h4>
                <div class="row g-3">
                    <?php foreach ($p['amenities'] as $amenity): ?>
                        <?php $icon = $amenityIconMap[$amenity] ?? 'fa-check'; ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="amenity-item">
                                <i class="fa <?= $icon ?> me-3 text-primary"></i>
                                <?= htmlspecialchars($amenity, ENT_QUOTES) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Map -->
            <div class="mb-5">
                <h4 class="fw-bold mb-4">Location Map</h4>
                <div class="rounded-4 overflow-hidden shadow-sm" style="height:400px;">
                    <div id="propertyMap" style="width:100%;height:100%;"></div>
                </div>
                <p class="text-muted small mt-2 mb-0">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    <?= htmlspecialchars($p['location'], ENT_QUOTES) ?>
                    <?php if ($p['pincode']): ?>
                        - <?= htmlspecialchars($p['pincode'], ENT_QUOTES) ?>
                    <?php endif; ?>
                </p>
            </div>

            <!-- Reviews -->
            <?php if (!empty($p['reviews'])): ?>
            <div class="mb-5">
                <h4 class="fw-bold mb-4">
                    Guest Reviews
                    <span class="badge bg-primary rounded-pill ms-2 fs-6"><?= count($p['reviews']) ?></span>
                </h4>
                <?php foreach ($p['reviews'] as $review): ?>
                <div class="glass-card p-4 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <strong><?= htmlspecialchars($review['reviewer_name'] ?? 'Guest', ENT_QUOTES) ?></strong>
                        <div>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= (int)$review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-muted mb-1 small">
                        <?= htmlspecialchars($review['review_text'], ENT_QUOTES) ?>
                    </p>
                    <small class="text-muted"><?= date('M j, Y', strtotime($review['created_at'])) ?></small>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>

        <!-- ── Right Sidebar ── -->
        <div class="col-lg-4">
            <div class="sticky-sidebar">

                <!-- Book Now / Agent Card -->
                <div class="glass-card p-4 mb-4">
                    <div class="text-center mb-4">
                        <img src="<?= htmlspecialchars($agentPhoto, ENT_QUOTES) ?>"
                             class="rounded-circle mb-3 shadow-sm"
                             style="width:100px;height:100px;object-fit:cover;" alt="Agent">
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($p['host_name'], ENT_QUOTES) ?></h5>
                        <p class="text-primary small fw-600"><?= htmlspecialchars($p['agent_title'], ENT_QUOTES) ?></p>
                        <?php if ($p['host_phone']): ?>
                            <p class="small text-muted mb-0">
                                <i class="fas fa-phone me-1"></i>
                                <?= htmlspecialchars($p['host_phone'], ENT_QUOTES) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <a href="<?= htmlspecialchars($userPageUrl('booking', ['id' => (int) $p['id']]), ENT_QUOTES, 'UTF-8') ?>"
                           data-booking-url="1"
                           class="btn btn-premium btn-primary-premium w-100 py-3 mb-3">
                            <i class="fas fa-calendar-check me-2"></i>Book Now
                        </a>
                        <p class="text-center text-muted small mb-0">
                            <i class="fas fa-shield-halved text-success me-1"></i>Secure booking
                        </p>
                    <?php else: ?>
                        <div class="alert alert-info text-center small mb-3">
                            <i class="fas fa-lock me-1"></i>
                            Please <a href="<?= htmlspecialchars($loginToBookUrl, ENT_QUOTES, 'UTF-8') ?>" class="fw-bold">login</a> to book this property.
                        </div>
                        <a href="<?= htmlspecialchars($loginToBookUrl, ENT_QUOTES, 'UTF-8') ?>"
                           class="btn btn-premium btn-primary-premium w-100 py-3">
                            <i class="fas fa-right-to-bracket me-2"></i>Login to Book
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Availability Calendar -->
                <div class="glass-card p-4 mb-4">
                    <h5 class="fw-bold mb-1">
                        <i class="fas fa-calendar-days text-primary me-2"></i>Availability
                    </h5>
                    <p class="text-muted small mb-3">
                        <span class="d-inline-block rounded me-1"
                              style="width:12px;height:12px;background:#ef4444;vertical-align:middle;"></span>Booked &nbsp;
                        <span class="d-inline-block rounded me-1"
                              style="width:12px;height:12px;background:#22c55e;vertical-align:middle;"></span>Available
                    </p>

                    <!-- Flatpickr inline calendar -->
                    <div id="availCalendar"></div>

                    <?php if (!empty($bookedRanges)): ?>
                    <div class="mt-3">
                        <p class="small fw-semibold text-muted mb-2">
                            <i class="fas fa-ban text-danger me-1"></i>Booked Periods:
                        </p>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($bookedRanges as $range): ?>
                            <li class="d-flex align-items-center gap-2 mb-1 small">
                                <span class="badge bg-danger rounded-pill px-2">Booked</span>
                                <span class="text-muted">
                                    <?= date('d M Y', strtotime($range['check_in'])) ?>
                                    <i class="fas fa-arrow-right mx-1" style="font-size:.65rem;"></i>
                                    <?= date('d M Y', strtotime($range['check_out'])) ?>
                                </span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php else: ?>
                    <p class="text-success small mt-2 mb-0">
                        <i class="fas fa-check-circle me-1"></i>All dates currently available!
                    </p>
                    <?php endif; ?>
                </div>
                <div class="glass-card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Property Summary</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="text-muted small">Price</td><td class="fw-bold"><?= htmlspecialchars($p['price'], ENT_QUOTES) ?><?= $p['status'] === 'For Rent' ? ' / night' : '' ?></td></tr>
                        <tr><td class="text-muted small">Type</td><td class="fw-bold"><?= htmlspecialchars($p['type'], ENT_QUOTES) ?></td></tr>
                        <tr><td class="text-muted small">Status</td><td><span class="badge <?= $statusBadge ?>"><?= htmlspecialchars($p['status'], ENT_QUOTES) ?></span></td></tr>
                        <tr><td class="text-muted small">Bedrooms</td><td class="fw-bold"><?= $p['beds'] ?></td></tr>
                        <tr><td class="text-muted small">Bathrooms</td><td class="fw-bold"><?= $p['baths'] ?></td></tr>
                        <tr><td class="text-muted small">Area</td><td class="fw-bold"><?= htmlspecialchars($p['area'], ENT_QUOTES) ?></td></tr>
                        <tr><td class="text-muted small">Location</td><td class="fw-bold"><?= htmlspecialchars($p['location'], ENT_QUOTES) ?></td></tr>
                        <?php if ($p['avg_rating'] > 0): ?>
                        <tr><td class="text-muted small">Rating</td><td class="fw-bold"><i class="fas fa-star text-warning me-1"></i><?= $p['avg_rating'] ?> / 5</td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <!-- Related Properties -->
                <?php if (!empty($p['related'])): ?>
                <div class="glass-card p-4">
                    <h5 class="fw-bold mb-4">Related Properties</h5>
                    <?php foreach ($p['related'] as $rel): ?>
                        <?php
                            $relImg = !empty($rel['image_url']) ? $rel['image_url'] : ($imageBase . '/property2.jpg');
                            $relUrl = $userPageUrl('property-detail', ['id' => (int) $rel['property_id']]);
                        ?>
                        <div class="d-flex mb-3 align-items-center">
                            <img src="<?= htmlspecialchars(preg_match('#^https?://#i', $relImg) ? $relImg : $imageBase . '/' . $relImg, ENT_QUOTES) ?>"
                                 class="rounded-3 me-3" style="width:80px;height:80px;object-fit:cover;" alt="" loading="lazy">
                            <div>
                                <h6 class="fw-bold mb-0">
                                    <a href="<?= htmlspecialchars($relUrl, ENT_QUOTES) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($rel['title'], ENT_QUOTES) ?>
                                    </a>
                                </h6>
                                <p class="text-muted small mb-0"><?= htmlspecialchars($rel['city'] ?? '', ENT_QUOTES) ?></p>
                                <p class="text-primary small mb-0 fw-bold">
                                    ₹<?= number_format((float)$rel['price_per_night'], 0) ?>
                                    <?= ($rel['listing_status'] ?? '') === 'For Rent' ? '/ night' : '' ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <a href="<?= $userPageUrl('grid-listing') ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-1">View All</a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<style>
.badge-float-right {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.78rem;
}
/* Leaflet map fix */
#propertyMap { z-index: 0; }

/* Flatpickr inline calendar customisation */
#availCalendar .flatpickr-calendar {
    width: 100% !important;
    box-shadow: none !important;
    border: none !important;
    background: transparent !important;
}
#availCalendar .flatpickr-day.booked-day {
    background: #fee2e2 !important;
    color: #ef4444 !important;
    border-color: #fca5a5 !important;
    cursor: not-allowed !important;
    text-decoration: line-through;
}
#availCalendar .flatpickr-day.booked-day:hover {
    background: #fecaca !important;
}
</style>

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
function changeImage(src, el) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumb-scroll img').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
}
</script>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    // Location string from PHP
    var locationQuery = <?= json_encode(trim($p['city'] . ', ' . $p['state'] . ', ' . $p['country'])) ?>;
    var propertyTitle = <?= json_encode($p['title']) ?>;

    // Nominatim geocoding (OpenStreetMap — free, no API key)
    var geocodeUrl = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(locationQuery);

    // Default fallback coords (India center)
    var defaultLat = 20.5937, defaultLng = 78.9629, defaultZoom = 5;

    var map = L.map('propertyMap').setView([defaultLat, defaultLng], defaultZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18
    }).addTo(map);

    // Custom marker icon
    var markerIcon = L.divIcon({
        className: '',
        html: '<div style="background:#6366f1;color:#fff;border-radius:50% 50% 50% 0;width:36px;height:36px;display:flex;align-items:center;justify-content:center;transform:rotate(-45deg);box-shadow:0 2px 8px rgba(0,0,0,.3);"><i class="fas fa-home" style="transform:rotate(45deg);font-size:16px;"></i></div>',
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        popupAnchor: [0, -38]
    });

    fetch(geocodeUrl, { headers: { 'Accept-Language': 'en' } })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.length > 0) {
                var lat = parseFloat(data[0].lat);
                var lng = parseFloat(data[0].lon);
                map.setView([lat, lng], 14);
                L.marker([lat, lng], { icon: markerIcon })
                    .addTo(map)
                    .bindPopup('<strong>' + propertyTitle + '</strong><br>' + locationQuery)
                    .openPopup();
            } else {
                // Fallback: show India map with a note
                map.setView([defaultLat, defaultLng], defaultZoom);
                L.marker([defaultLat, defaultLng], { icon: markerIcon })
                    .addTo(map)
                    .bindPopup('<strong>' + propertyTitle + '</strong><br>' + locationQuery)
                    .openPopup();
            }
        })
        .catch(function () {
            // Network error fallback
            L.marker([defaultLat, defaultLng], { icon: markerIcon })
                .addTo(map)
                .bindPopup('<strong>' + propertyTitle + '</strong>')
                .openPopup();
        });
})();
</script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
(function () {
    var bookedRanges = <?= $bookedJson ?>;

    // Booked dates ka set banao (YYYY-MM-DD strings)
    var bookedDates = new Set();
    bookedRanges.forEach(function (range) {
        var cur = new Date(range.from);
        var end = new Date(range.to);
        // check_in se check_out - 1 tak (checkout day available hoti hai)
        while (cur < end) {
            bookedDates.add(cur.toISOString().split('T')[0]);
            cur.setDate(cur.getDate() + 1);
        }
    });

    var calEl = document.getElementById('availCalendar');
    if (!calEl) return;

    flatpickr(calEl, {
        inline: true,
        mode: 'single',
        minDate: 'today',
        dateFormat: 'Y-m-d',
        // Booked dates disable karo
        disable: bookedRanges.map(function (r) {
            return { from: r.from, to: r.to };
        }),
        onDayCreate: function (dObj, dStr, fp, dayElem) {
            var d = dayElem.dateObj;
            if (!d) return;
            var key = d.toISOString().split('T')[0];
            if (bookedDates.has(key)) {
                dayElem.classList.add('booked-day');
                dayElem.title = 'Already booked';
            }
        },
        // Click pe Book Now link mein date pre-fill karo
        onChange: function (selectedDates, dateStr) {
            var bookBtn = document.querySelector('a[data-booking-url]');
            if (bookBtn && dateStr) {
                var url = new URL(bookBtn.getAttribute('href'), window.location.origin);
                url.searchParams.set('check_in', dateStr);
                bookBtn.setAttribute('href', url.pathname + url.search);
            }
        }
    });
})();
</script>
