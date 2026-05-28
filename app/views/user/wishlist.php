<?php
$properties = $pageData['properties'] ?? [];
$wishlistUrl = $userPageUrl('wishlist');

$assetImage = static function (string $image) use ($imageBase): string {
    if (preg_match('#^https?://#i', $image)) return $image;
    return $imageBase . '/' . ltrim($image, '/');
};
?>

<header class="listing-header">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">My Wishlist</h1>
        <p class="lead opacity-75">Your saved properties, ready when you are.</p>
    </div>
</header>

<div class="container pt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">My Wishlist</li>
        </ol>
    </nav>
</div>

<div class="container py-5">
    <?php if (empty($properties)): ?>
        <div class="text-center py-5">
            <div class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-light"
                 style="width:86px;height:86px;">
                <i class="fa-regular fa-heart fa-2x text-danger"></i>
            </div>
            <h3 class="fw-bold mb-2">No saved properties yet</h3>
            <p class="text-muted mb-4">Save properties from listings or detail pages and they will appear here.</p>
            <a href="<?= $userPageUrl('grid-listing') ?>" class="btn btn-premium btn-primary-premium rounded-pill px-4">
                Browse Properties
            </a>
        </div>
    <?php else: ?>
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="fw-bold h4 mb-0">Saved Properties</h2>
            <span class="badge bg-primary rounded-pill"><?= count($properties) ?> Saved</span>
        </div>

        <div class="row g-4">
            <?php foreach ($properties as $prop): ?>
                <?php
                    $detailUrl = $userPageUrl('property-detail', ['id' => (int) $prop['id']]);
                    $removeUrl = $userPageUrl('toggle-wishlist', ['id' => (int) $prop['id'], 'return' => $wishlistUrl]);
                    $imgSrc = $assetImage($prop['image'] ?: 'property1.jpg');
                ?>
                <div class="col-md-6 col-xl-4">
                    <div class="property-card glass-card h-100">
                        <div class="property-image-wrapper">
                            <img src="<?= htmlspecialchars($imgSrc, ENT_QUOTES) ?>"
                                 alt="<?= htmlspecialchars($prop['title'], ENT_QUOTES) ?>"
                                 loading="lazy">
                            <a href="<?= htmlspecialchars($removeUrl, ENT_QUOTES) ?>"
                               class="wishlist-remove"
                               aria-label="Remove from wishlist"
                               title="Remove from wishlist">
                                <i class="fa-solid fa-heart"></i>
                            </a>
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
                                <small class="fs-6 text-muted fw-normal"><?= htmlspecialchars($prop['price_suffix'] ?? '', ENT_QUOTES) ?></small>
                            </p>
                            <div class="border-top pt-3 d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-bed me-1"></i> <?= (int)$prop['beds'] ?></span>
                                <span><i class="fas fa-bath me-1"></i> <?= (int)$prop['baths'] ?></span>
                                <span><i class="fas fa-vector-square me-1"></i> <?= htmlspecialchars($prop['area'], ENT_QUOTES) ?></span>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES) ?>"
                                   class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill">View Details</a>
                                <a href="<?= htmlspecialchars($removeUrl, ENT_QUOTES) ?>"
                                   class="btn btn-outline-danger btn-sm rounded-pill">Remove</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.wishlist-remove {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: #ef4444;
    box-shadow: 0 8px 20px rgba(15,23,42,.15);
    text-decoration: none;
    z-index: 3;
}
.wishlist-remove:hover {
    color: #fff;
    background: #dc2626;
}
</style>
