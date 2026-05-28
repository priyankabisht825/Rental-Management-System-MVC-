<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) return;

$stats          = $pageData['stats']             ?? [];
$recentBookings = $pageData['recent_bookings']   ?? [];
$featured       = $pageData['featured_property'] ?? [];
?>

<div class="p-4">

  <!-- Welcome header -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <h2 class="fw-bold mb-1">Welcome back, Administrator</h2>
      <p class="text-muted mb-0">Live dashboard values are fetched from the database.</p>
    </div>
    <div class="text-md-end">
      <span class="section-label d-block">Market Status</span>
      <span class="d-flex align-items-center gap-2 text-primary fw-bold justify-content-md-end">
        <span class="rounded-circle bg-primary d-inline-block" style="width:8px;height:8px;animation:pulse 1.5s infinite;"></span>Live
      </span>
    </div>
  </div>

  <!-- Main stat cards -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
      <div class="stat-card db-card" data-label="Total Portfolio Revenue">
        <p class="section-label mb-1">Total Portfolio Revenue</p>
        <h3 class="fw-bold text-primary mb-0" style="font-size:2rem;"><?= money($stats['revenue'] ?? 0) ?></h3>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card db-card" data-label="Active Bookings">
        <p class="section-label mb-1">Active Bookings</p>
        <h3 class="fw-bold mb-0" style="font-size:1.75rem;"><?= e($stats['active_bookings'] ?? 0) ?></h3>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card db-card" data-label="New Registrations">
        <p class="section-label mb-1">New Registrations</p>
        <h3 class="fw-bold mb-0" style="font-size:1.75rem;"><?= e($stats['new_users'] ?? 0) ?></h3>
      </div>
    </div>
  </div>

  <!-- Secondary stat cards -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Last 30 Days Revenue',    money($stats['month_revenue'] ?? 0)],
      ['Pending Host Approval',   e($stats['pending_hosts'] ?? 0)],
      ['Average Review Rating',   number_format((float)($stats['avg_rating'] ?? 0), 2)],
      ['Completed Bookings',      e($stats['completed_bookings'] ?? 0)],
    ] as [$label, $val]): ?>
    <div class="col-6 col-md-3">
      <div class="stat-card db-card" data-label="<?= htmlspecialchars($label) ?>">
        <p class="section-label mb-1"><?= $label ?></p>
        <p class="fw-semibold fs-5 mb-0"><?= $val ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Recent Bookings + DB Summary -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
      <div class="stat-card h-100">
        <h5 class="fw-semibold mb-3">Recent Bookings</h5>
        <?php if (!$recentBookings): ?>
          <p class="text-muted">No recent bookings yet.</p>
        <?php else: ?>
        <div id="db-recent-bookings">
          <?php foreach ($recentBookings as $b): ?>
          <div class="d-flex justify-content-between align-items-start py-3 border-bottom db-booking-row"
               data-search="<?= e(strtolower($b['property_title'] . ' ' . $b['guest_name'] . ' ' . $b['status'])) ?>">
            <div>
              <p class="fw-semibold mb-0"><?= e($b['property_title']) ?></p>
              <small class="text-muted"><?= e($b['guest_name']) ?>, <?= shortDate($b['check_in']) ?> to <?= shortDate($b['check_out']) ?></small>
            </div>
            <div class="text-end">
              <p class="fw-semibold mb-0"><?= money($b['total_amount']) ?></p>
              <small class="text-muted"><?= e(ucfirst($b['status'])) ?></small>
            </div>
          </div>
          <?php endforeach; ?>
          <p id="db-no-results" class="text-center text-muted py-4 d-none">No matching bookings</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="stat-card h-100 db-card" data-label="Database Summary">
        <h5 class="fw-semibold mb-3">Database Summary</h5>
        <p class="text-muted mb-1">Properties listed</p>
        <p class="fw-bold text-primary mb-0" style="font-size:3rem;"><?= e($stats['properties'] ?? 0) ?></p>
      </div>
    </div>
  </div>

  <!-- Featured property -->
  <?php if ($featured): ?>
  <div class="stat-card" style="background:#001f29;color:#fff;">
    <div class="row align-items-center g-4">
      <div class="col-12 col-md-4">
        <div class="rounded overflow-hidden" style="height:180px;background:#0d2a35;">
          <?php if ($featured['image_url']): ?>
          <img src="<?= e(safe_media_url($featured['image_url'], default_property_image_url())) ?>" alt="<?= e($featured['title']) ?>" class="w-100 h-100" style="object-fit:cover;">
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-md-8">
        <span class="badge bg-primary text-white mb-2" style="font-size:.7rem;letter-spacing:.1em;">FEATURED PROPERTY</span>
        <h4 class="fw-bold text-white"><?= e($featured['title']) ?></h4>
        <p class="mb-2" style="color:rgba(89,212,255,.7);">
          <?= e(trim(($featured['city'] ?? '') . ', ' . ($featured['state'] ?? ''), ', ')) ?> has
          <?= e($featured['booking_count']) ?> booking records and an average rating of
          <?= number_format((float)$featured['rating'], 2) ?>.
        </p>
        <p class="fw-bold fs-5 text-white mb-0"><?= money($featured['price_per_night']) ?> / night</p>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>
