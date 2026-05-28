<?php
// $assetBase aur $imageBase layout se aate hain
$assetBase = $assetBase ?? 'assets';
$imageBase = $assetBase . '/images/user';

// DB se aaye slider images, fallback static slides agar khaali ho
$slides = !empty($sliderImages) ? $sliderImages : [
    [
        'property_id'     => 0,
        'image_url'       => $imageBase . '/slide2.jpg',
        'title'           => 'Luxury Villa in NYC Grand Avenue',
        'price_per_night' => 2500000,
        'city'            => 'New York',
        'state'           => 'NY',
        'badge_label'     => 'Featured Property',
        'badge_class'     => 'bg-primary',
        'description'     => 'Experience the pinnacle of urban living with breathtaking views and premium amenities.',
    ],
    [
        'property_id'     => 0,
        'image_url'       => $imageBase . '/slide1.jpg',
        'title'           => 'Modern Apartment in Downtown Manhattan',
        'price_per_night' => 850000,
        'city'            => 'Manhattan',
        'state'           => 'NY',
        'badge_label'     => 'Newly Listed',
        'badge_class'     => 'bg-info',
        'description'     => 'Sleek design meets comfort in this stunning centrally located residence.',
    ],
];

$badgeClasses = ['bg-primary', 'bg-info', 'bg-success', 'bg-warning', 'bg-danger'];
?>

<!-- 
 HERO SLIDER
 -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-inner h-100">
        <?php foreach ($slides as $i => $slide):
            $propId    = (int) ($slide['property_id'] ?? 0);
            $title     = htmlspecialchars($slide['title'] ?? 'Premium Property', ENT_QUOTES, 'UTF-8');
            $imgUrl    = htmlspecialchars($slide['image_url'] ?? '', ENT_QUOTES, 'UTF-8');
            $price     = '₹' . number_format((float) ($slide['price_per_night'] ?? 0), 0);
            $location  = trim(implode(', ', array_filter([
                $slide['city']  ?? '',
                $slide['state'] ?? '',
            ])));
            $desc      = htmlspecialchars(
                $slide['description'] ?? ($location ? 'Located in ' . $location : 'Discover this premium property.'),
                ENT_QUOTES, 'UTF-8'
            );
            $badge     = htmlspecialchars($slide['badge_label'] ?? 'Featured Property', ENT_QUOTES, 'UTF-8');
            $badgeCls  = htmlspecialchars($slide['badge_class'] ?? $badgeClasses[$i % count($badgeClasses)], ENT_QUOTES, 'UTF-8');
            $detailUrl = $propId
                ? htmlspecialchars('index.php?module=user&page=property-detail&id=' . $propId, ENT_QUOTES, 'UTF-8')
                : '#';
        ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> h-100">
            <img src="<?= $imgUrl ?>" class="d-block w-100" alt="<?= $title ?>">
            <div class="hero-overlay">
                <div class="container">
                    <div class="hero-content">
                        <span class="badge <?= $badgeCls ?> mb-3"><?= $badge ?></span>
                        <h1><?= $title ?></h1>
                        <p><?= $desc ?></p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="<?= $detailUrl ?>" class="btn btn-premium btn-primary-premium fs-5">
                                View Details
                            </a>
                            <div class="glass p-2 rounded-3 d-flex align-items-center">
                                <span class="fs-4 fw-bold text-white ms-2"><?= $price ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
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

<!-- 
SEARCH MODULE
 -->
<section class="search-module py-5">
    <div class="container">
        <div class="glass-card search-card p-4 mx-auto">
            <form class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Property Type</label>
                    <select class="form-select form-control-premium">
                        <option>Any Type</option>
                        <option>Villa</option>
                        <option>Apartment</option>
                        <option>Family House</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Location</label>
                    <select class="form-select form-control-premium">
                        <option>Any Location</option>
                        <option>New York</option>
                        <option>Los Angeles</option>
                        <option>Miami</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Price Range</label>
                    <select class="form-select form-control-premium">
                        <option>Any Price</option>
                        <option>?1L - ?5L</option>
                        <option>?5L - ?1Cr</option>
                        <option>?1Cr+</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="showToast('Searching for properties...', 'info')"
                            class="btn btn-premium btn-primary-premium w-100 py-3">
                        <i class="fas fa-search me-2"></i> Search Properties
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- 
 FEATURES
 -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="featured-icon-box shadow-sm">
                    <div class="icon-circle"><i class="fas fa-location-dot"></i></div>
                    <h4>Search Anywhere</h4>
                    <p class="text-muted">Find your dream home in your favorite neighborhood with our advanced map search features.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="featured-icon-box shadow-sm">
                    <div class="icon-circle"><i class="fas fa-user-tie"></i></div>
                    <h4>Friendly Agents</h4>
                    <p class="text-muted">Our expert agents are here to guide you through every step of your real estate journey.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="featured-icon-box shadow-sm">
                    <div class="icon-circle"><i class="fas fa-key"></i></div>
                    <h4>Buy or Rent</h4>
                    <p class="text-muted">Whether you're looking to invest or find a temporary home, we have options for everyone.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!--  RECENTLY LISTED-->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
            <div>
                <h2 class="fw-bold mb-0">Recently Listed</h2>
                <p class="text-muted mb-0">Discover the newest properties on the market</p>
            </div>
            <a href="index.php?module=user&page=grid-listing" class="btn btn-outline-primary rounded-pill px-4">
                View All Properties
            </a>
        </div>

        <div class="row g-4">
            <?php if (!empty($recentProperties)): ?>
                <?php foreach ($recentProperties as $prop):
                    $propDetailUrl = htmlspecialchars(
                        'index.php?module=user&page=property-detail&id=' . (int) $prop['property_id'],
                        ENT_QUOTES, 'UTF-8'
                    );
                    $propTitle  = htmlspecialchars($prop['title'] ?? 'Property', ENT_QUOTES, 'UTF-8');
                    $propCity   = htmlspecialchars(trim(($prop['city'] ?? '') . ', ' . ($prop['state'] ?? '')), ENT_QUOTES, 'UTF-8');
                    $propPrice  = '₹' . number_format((float) ($prop['price_per_night'] ?? 0), 0);
                    $propImg    = htmlspecialchars($prop['image_url'] ?? ($imageBase . '/property4.jpg'), ENT_QUOTES, 'UTF-8');
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="property-card glass-card h-100">
                        <div class="property-image-wrapper">
                            <img src="<?= $propImg ?>" alt="<?= $propTitle ?>">
                            <span class="badge-float bg-primary text-white">For Rent</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold">
                                <a href="<?= $propDetailUrl ?>" class="text-decoration-none text-dark">
                                    <?= $propTitle ?>
                                </a>
                            </h5>
                            <p class="text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i><?= $propCity ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-4 fw-bold text-primary"><?= $propPrice ?> <small class="text-muted fs-6">/ night</small></span>
                            </div>
                            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    <i class="fas fa-star text-warning me-1"></i>
                                    <?= number_format((float) ($prop['avg_rating'] ?? 0), 1) ?>
                                    <span class="ms-1">(<?= (int) ($prop['review_count'] ?? 0) ?> reviews)</span>
                                </div>
                                <a href="<?= $propDetailUrl ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback static cards jab DB khaali ho -->
                <div class="col-lg-4 col-md-6">
                    <div class="property-card glass-card h-100">
                        <div class="property-image-wrapper">
                            <img src="<?= htmlspecialchars($imageBase, ENT_QUOTES, 'UTF-8') ?>/property4.jpg" alt="116 Waverly Place">
                            <span class="badge-float bg-success text-white">For Rent</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold"><a href="#" class="text-decoration-none text-dark">116 Waverly Place</a></h5>
                            <p class="text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i> NYC, West Village</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-4 fw-bold text-primary">?2,800 <small class="text-muted fs-6">/ mo</small></span>
                            </div>
                            <div class="border-top pt-3 d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-bed me-1"></i> 3 Beds</span>
                                <span><i class="fas fa-bath me-1"></i> 2 Baths</span>
                                <span><i class="fas fa-vector-square me-1"></i> 1,200 sqft</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="property-card glass-card h-100">
                        <div class="property-image-wrapper">
                            <img src="<?= htmlspecialchars($imageBase, ENT_QUOTES, 'UTF-8') ?>/property3.jpg" alt="232 East 63rd Street">
                            <span class="badge-float bg-primary text-white">For Sale</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold"><a href="#" class="text-decoration-none text-dark">232 East 63rd Street</a></h5>
                            <p class="text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i> NYC, Upper East Side</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-4 fw-bold text-primary">?1,250,000</span>
                            </div>
                            <div class="border-top pt-3 d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-bed me-1"></i> 4 Beds</span>
                                <span><i class="fas fa-bath me-1"></i> 3 Baths</span>
                                <span><i class="fas fa-vector-square me-1"></i> 2,500 sqft</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="property-card glass-card h-100">
                        <div class="property-image-wrapper">
                            <img src="<?= htmlspecialchars($imageBase, ENT_QUOTES, 'UTF-8') ?>/property5.jpg" alt="55 Warren Street">
                            <span class="badge-float bg-primary text-white">For Sale</span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold"><a href="#" class="text-decoration-none text-dark">55 Warren Street</a></h5>
                            <p class="text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i> NYC, Tribeca</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fs-4 fw-bold text-primary">?3,200,000</span>
                            </div>
                            <div class="border-top pt-3 d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-bed me-1"></i> 5 Beds</span>
                                <span><i class="fas fa-bath me-1"></i> 4 Baths</span>
                                <span><i class="fas fa-vector-square me-1"></i> 4,000 sqft</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
