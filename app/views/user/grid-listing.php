<?php
// Data injected by UserController
$listing   = $pageData['listing']   ?? ['properties' => [], 'total' => 0, 'total_pages' => 0, 'page' => 1];
$locations = $pageData['locations'] ?? [];
$types     = $pageData['types']     ?? [];
$filters   = $pageData['filters']   ?? [];
$dbError   = $pageData['db_error']  ?? '';

$properties  = $listing['properties']  ?? [];
$total       = $listing['total']       ?? 0;
$totalPages  = $listing['total_pages'] ?? 1;
$currentPage = $listing['page']        ?? 1;

// Build a query-string helper (preserve all current params, change one key)
$qsSet = static function (string $key, string $value) use ($filters): string {
    $p = [
        'module'    => 'user',
        'page'      => 'grid-listing',
        'location'  => $filters['location']  ?? '',
        'check_in'  => $filters['check_in']  ?? '',
        'check_out' => $filters['check_out'] ?? '',
        'guests'    => $filters['guests']    ?? '',
        'type'      => $filters['type']       ?? '',
        'status'    => $filters['status']     ?? '',
        'min_price' => $filters['min_price']  ?? '',
        'max_price' => $filters['max_price']  ?? '',
        'beds'      => $filters['beds']       ?? '',
        'search'    => $filters['search']     ?? '',
        'sort'      => $filters['sort']       ?? '',
        'p'         => '1',
    ];
    $p[$key] = $value;
    return user_page_url('grid-listing', array_filter($p, fn($v) => $v !== ''));
};

$amenityIcons = [
    'Pool'              => 'fa-swimming-pool',
    'WiFi'              => 'fa-wifi',
    'Air Conditioning'  => 'fa-snowflake',
    'Heating'           => 'fa-fire',
    'Security'          => 'fa-camera',
    'Parking'           => 'fa-car',
    'Gym'               => 'fa-dumbbell',
    'Cable TV'          => 'fa-tv',
    'Concierge'         => 'fa-bell-concierge',
    'Smart Home'        => 'fa-house-signal',
    'Garden'            => 'fa-seedling',
    'Fireplace'         => 'fa-fire-flame-curved',
    'Doorman'           => 'fa-user-shield',
];

$assetImage = static function (string $image) use ($imageBase): string {
    if (preg_match('#^https?://#i', $image)) return $image;
    return $imageBase . '/' . ltrim($image, '/');
};

$currentListUrl = user_page_url('grid-listing', $_GET);
?>

<!-- Header -->
<header class="listing-header">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Available Properties</h1>
        <p class="lead opacity-75">Browse our curated list of premium properties across the city.</p>
    </div>
</header>

<!-- Breadcrumb -->
<div class="container pt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Properties</li>
        </ol>
    </nav>
</div>

<?php if ($dbError): ?>
<div class="alert alert-warning rounded-0 mb-0 text-center small">
    Live data unavailable. Showing demo properties. (<?= htmlspecialchars($dbError, ENT_QUOTES) ?>)
</div>
<?php endif; ?>

<div class="container py-5">
    <div class="row g-4">

        <!-- ── Sidebar Filters ── -->
        <div class="col-lg-3">
            <div class="sidebar-premium">
                <form method="GET" action="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" id="filterForm">
                    <input type="hidden" name="p"      value="1">

                    <div class="glass-card p-4 mb-4">
                        <h4 class="fw-bold mb-4">Filter Search</h4>

                        <!-- Keyword Search -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keyword Search</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control form-control-premium"
                                       placeholder="Title, city…"
                                       value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES) ?>">
                                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Location</label>
                            <select name="location" class="form-select form-control-premium">
                                <option value="">Anywhere</option>
                                <?php foreach ($locations as $loc): ?>
                                    <option value="<?= htmlspecialchars($loc, ENT_QUOTES) ?>"
                                        <?= ($filters['location'] ?? '') === $loc ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($loc, ENT_QUOTES) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select form-control-premium">
                                <option value="">All Status</option>
                                <option value="For Rent" <?= ($filters['status'] ?? '') === 'For Rent' ? 'selected' : '' ?>>For Rent</option>
                            </select>
                        </div>

                        <!-- Property Type -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Property Type</label>
                            <select name="type" class="form-select form-control-premium">
                                <option value="">Any Type</option>
                                <?php
                                $allTypes = ['Villa','Apartment','Family House','Studio','Penthouse','Condo'];
                                // DB se aaye types bhi merge karo
                                $mergedTypes = array_unique(array_merge($allTypes, $types));
                                sort($mergedTypes);
                                foreach ($mergedTypes as $t):
                                ?>
                                    <option value="<?= htmlspecialchars($t, ENT_QUOTES) ?>"
                                        <?= ($filters['type'] ?? '') === $t ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t, ENT_QUOTES) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Dates -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Check-in</label>
                            <input type="date" name="check_in" id="gl_checkin" class="form-control form-control-premium"
                                   min="<?= date('Y-m-d') ?>"
                                   value="<?= htmlspecialchars($filters['check_in'] ?? '', ENT_QUOTES) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Check-out</label>
                            <input type="date" name="check_out" id="gl_checkout" class="form-control form-control-premium"
                                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                   value="<?= htmlspecialchars($filters['check_out'] ?? '', ENT_QUOTES) ?>">
                        </div>

                        <!-- Beds -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Min Bedrooms</label>
                            <select name="beds" class="form-select form-control-premium">
                                <option value="">Any</option>
                                <?php foreach ([1,2,3,4,5] as $b): ?>
                                    <option value="<?= $b ?>" <?= (int)($filters['beds'] ?? 0) === $b ? 'selected' : '' ?>><?= $b ?>+</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Number of Guests</label>
                            <select name="guests" class="form-select form-control-premium">
                                <option value="">Any</option>
                                <?php foreach ([1,2,3,4,5,6,8,10] as $guestCount): ?>
                                    <option value="<?= $guestCount ?>" <?= (int)($filters['guests'] ?? 0) === $guestCount ? 'selected' : '' ?>>
                                        <?= $guestCount ?><?= $guestCount >= 10 ? '+' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Guest filter currently uses approx. 2 guests per bedroom.</div>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Price Range (₹/night)</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control form-control-premium small"
                                           placeholder="Min" min="0"
                                           value="<?= htmlspecialchars($filters['min_price'] ?? '', ENT_QUOTES) ?>">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control form-control-premium small"
                                           placeholder="Max" min="0"
                                           value="<?= htmlspecialchars($filters['max_price'] ?? '', ENT_QUOTES) ?>">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium btn-primary-premium w-100">Apply Filters</button>
                        <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary w-100 mt-2 btn-sm">Clear All</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Listings Grid ── -->
        <div class="col-lg-9">

            <!-- Toolbar -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <h2 class="fw-bold h4 mb-0 me-3">Properties Found</h2>
                    <span class="badge bg-primary rounded-pill"><?= $total ?> Results</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label class="small text-muted mb-0">Sort:</label>
                    <select class="form-select form-select-sm" style="width:160px"
                            onchange="window.location.href='<?= $qsSet('sort', '__SORT__') ?>'.replace('__SORT__', this.value)">
                        <option value=""        <?= empty($filters['sort']) ? 'selected' : '' ?>>Newest First</option>
                        <option value="price_asc"  <?= ($filters['sort'] ?? '') === 'price_asc'  ? 'selected' : '' ?>>Price: Low → High</option>
                        <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High → Low</option>
                        <option value="oldest"     <?= ($filters['sort'] ?? '') === 'oldest'     ? 'selected' : '' ?>>Oldest First</option>
                    </select>
                </div>
            </div>

            <!-- Quick filter chips -->
            <div class="mb-4">
                <a href="<?= $qsSet('type', '') ?>&<?= http_build_query(array_filter(['module'=>'user','page'=>'grid-listing','status'=>$filters['status']??'','location'=>$filters['location']??''])) ?>"
                   class="filter-chip <?= empty($filters['type']) ? 'active' : '' ?>">All Types</a>
                <?php
                $chipTypes = array_unique(array_merge(
                    ['Villa','Apartment','Family House','Studio','Penthouse','Condo'],
                    $types
                ));
                sort($chipTypes);
                foreach ($chipTypes as $t):
                ?>
                    <a href="<?= $qsSet('type', ($filters['type'] ?? '') === $t ? '' : $t) ?>"
                       class="filter-chip <?= ($filters['type'] ?? '') === $t ? 'active' : '' ?>">
                       <?= htmlspecialchars($t, ENT_QUOTES) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Property Cards -->
            <?php if (empty($properties)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No properties found</h4>
                    <p class="text-muted">Try adjusting your search filters.</p>
                    <a href="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">View All Properties</a>
                </div>
            <?php else: ?>
            <div class="row g-4" id="propertyGrid">
                <?php foreach ($properties as $prop): ?>
                    <?php
                        $statusBadgeClass = 'bg-success'; // Sirf For Rent
                        $detailUrl = $userPageUrl('property-detail', ['id' => (int) $prop['id']]);
                        $imgSrc    = $assetImage($prop['image'] ?: 'property1.jpg');
                        $isSaved   = !empty($prop['is_wishlisted']);
                        $wishUrl   = $userPageUrl('toggle-wishlist', ['id' => (int) $prop['id'], 'return' => $currentListUrl]);
                    ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="property-card glass-card h-100">
                            <div class="property-image-wrapper">
                                <img src="<?= htmlspecialchars($imgSrc, ENT_QUOTES) ?>"
                                     alt="<?= htmlspecialchars($prop['title'], ENT_QUOTES) ?>"
                                     loading="lazy">
                                <span class="badge-float <?= $statusBadgeClass ?> text-white">
                                    <?= htmlspecialchars($prop['status'], ENT_QUOTES) ?>
                                </span>
                                <a href="<?= htmlspecialchars($wishUrl, ENT_QUOTES) ?>"
                                   class="wishlist-float <?= $isSaved ? 'active' : '' ?>"
                                   aria-label="<?= $isSaved ? 'Remove from wishlist' : 'Add to wishlist' ?>"
                                   title="<?= $isSaved ? 'Remove from wishlist' : 'Add to wishlist' ?>">
                                    <i class="<?= $isSaved ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                                </a>
                                <?php if ($prop['avg_rating'] > 0): ?>
                                <span class="badge-float-right bg-dark bg-opacity-75 text-white" style="top:54px;">
                                    <i class="fas fa-star text-warning me-1"></i><?= $prop['avg_rating'] ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <p class="small text-muted mb-1"><?= htmlspecialchars($prop['type'], ENT_QUOTES) ?></p>
                                <h5 class="fw-bold mb-1">
                                    <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES) ?>"
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($prop['title'], ENT_QUOTES) ?>
                                    </a>
                                </h5>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?= htmlspecialchars($prop['location'], ENT_QUOTES) ?>
                                </p>
                                <p class="fs-5 fw-bold text-primary mb-3">
                                    <?= htmlspecialchars($prop['price'], ENT_QUOTES) ?>
                                    <?php if ($prop['price_suffix']): ?>
                                        <small class="fs-6 text-muted fw-normal"><?= htmlspecialchars($prop['price_suffix'], ENT_QUOTES) ?></small>
                                    <?php endif; ?>
                                </p>
                                <div class="border-top pt-3 d-flex justify-content-between text-muted small">
                                    <span><i class="fas fa-bed me-1"></i> <?= $prop['beds'] ?></span>
                                    <span><i class="fas fa-bath me-1"></i> <?= $prop['baths'] ?></span>
                                    <span><i class="fas fa-vector-square me-1"></i> <?= htmlspecialchars($prop['area'], ENT_QUOTES) ?></span>
                                </div>
                                <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES) ?>"
                                   class="btn btn-outline-primary btn-sm w-100 mt-3 rounded-pill">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5" aria-label="Property pagination">
                <ul class="pagination justify-content-center gap-1">
                    <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3" href="<?= $qsSet('p', (string)($currentPage - 1)) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                            <a class="page-link rounded-pill px-3" href="<?= $qsSet('p', (string)$i) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3" href="<?= $qsSet('p', (string)($currentPage + 1)) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
                <p class="text-center text-muted small mt-2">
                    Page <?= $currentPage ?> of <?= $totalPages ?> &mdash; <?= $total ?> properties
                </p>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.wishlist-float {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ef4444;
    background: rgba(255,255,255,.95);
    box-shadow: 0 8px 20px rgba(15,23,42,.15);
    text-decoration: none;
    z-index: 3;
}
.wishlist-float.active {
    color: #fff;
    background: #ef4444;
}
.wishlist-float:hover {
    color: #fff;
    background: #ef4444;
}
</style>

<script>
// Check-in change hone par check-out min auto-update
(function () {
    var ci = document.getElementById('gl_checkin');
    var co = document.getElementById('gl_checkout');
    if (!ci || !co) return;
    ci.addEventListener('change', function () {
        if (!this.value) return;
        var next = new Date(this.value);
        next.setDate(next.getDate() + 1);
        var minDate = next.toISOString().split('T')[0];
        co.min = minDate;
        if (co.value && co.value <= this.value) {
            co.value = minDate;
        }
    });
})();

// Select/input change hone par form auto-submit (optional UX improvement)
// Sirf select elements ke liye — text/number inputs ke liye nahi (user type karta hai)
(function () {
    var form = document.getElementById('filterForm');
    if (!form) return;
    form.querySelectorAll('select').forEach(function (sel) {
        sel.addEventListener('change', function () {
            form.submit();
        });
    });
})();
</script>
