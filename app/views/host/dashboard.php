<?php
$hostName      = $pageData['host_name']       ?? 'Host';
$totalEarned   = $pageData['total_earned']    ?? 0;
$totalBookings = $pageData['total_bookings']  ?? 0;
$confirmed     = $pageData['confirmed']       ?? 0;
$pending       = $pageData['pending']         ?? 0;
$cancelled     = $pageData['cancelled']       ?? 0;
$properties    = $pageData['properties']      ?? [];
$recentBookings= $pageData['recent_bookings'] ?? [];

function dashBadge(string $status): string {
    return match($status) {
        'confirmed'  => '<span class="badge bg-success">Confirmed</span>',
        'completed'  => '<span class="badge bg-primary">Completed</span>',
        'pending'    => '<span class="badge bg-warning text-dark">Pending</span>',
        'cancelled'  => '<span class="badge bg-danger">Cancelled</span>',
        default      => '<span class="badge bg-secondary">' . htmlspecialchars($status, ENT_QUOTES) . '</span>',
    };
}
?>

<section class="pt-5 mt-5">
<div class="container pt-4 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-5">
        <div>
            <h2 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars($hostName, ENT_QUOTES) ?> <i class="fas fa-hand-wave me-1"></i></h2>
            <p class="text-muted mb-0">Here's what's happening with your properties today.</p>
        </div>
        <a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Add New Property
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="mb-2" style="font-size:2rem;"><i class="fas fa-sack-dollar me-1"></i></div>
                <div class="fw-bold fs-4 text-success">₹<?= number_format($totalEarned, 0) ?></div>
                <div class="text-muted small mt-1">Total Earnings</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="mb-2" style="font-size:2rem;"><i class="fas fa-house me-1"></i></div>
                <div class="fw-bold fs-4"><?= count($properties) ?></div>
                <div class="text-muted small mt-1">Properties Listed</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="mb-2" style="font-size:2rem;"><i class="fas fa-hourglass-half me-1"></i></div>
                <div class="fw-bold fs-4 text-warning"><?= $pending ?></div>
                <div class="text-muted small mt-1">Pending Approvals</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-4 text-center h-100">
                <div class="mb-2" style="font-size:2rem;"><i class="fas fa-circle-check me-1"></i></div>
                <div class="fw-bold fs-4 text-success"><?= $confirmed ?></div>
                <div class="text-muted small mt-1">Confirmed Bookings</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Recent Bookings -->
        <div class="col-lg-7">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i>Recent Bookings</h5>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                </div>

                <?php if (empty($recentBookings)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar fa-2x mb-3 opacity-25"></i>
                        <p>No bookings yet.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                    <?php foreach ($recentBookings as $b): ?>
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:var(--bg-secondary, #f8f8f8);">
                            <div>
                                <div class="fw-semibold small"><?= htmlspecialchars($b['property_title'] ?? '', ENT_QUOTES) ?></div>
                                <div class="text-muted" style="font-size:.8rem;">
                                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($b['guest_name'] ?? '', ENT_QUOTES) ?>
                                    &nbsp;·&nbsp;
                                    <?= date('d M', strtotime($b['check_in'])) ?> → <?= date('d M Y', strtotime($b['check_out'])) ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <?= dashBadge($b['status'] ?? '') ?>
                                <div class="fw-bold text-success small mt-1">₹<?= number_format((float)($b['total_amount'] ?? 0), 0) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Properties + Quick Actions -->
        <div class="col-lg-5 d-flex flex-column gap-4">

            <!-- Quick Actions -->
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary rounded-pill text-start">
                        <i class="fas fa-calendar-check me-2"></i>Manage Bookings
                        <?php if ($pending > 0): ?>
                            <span class="badge bg-warning text-dark ms-1"><?= $pending ?> pending</span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary rounded-pill text-start">
                        <i class="fas fa-building me-2"></i>My Properties
                    </a>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-earnings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-success rounded-pill text-start">
                        <i class="fas fa-chart-line me-2"></i>View Earnings
                    </a>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-guests'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-info rounded-pill text-start">
                        <i class="fas fa-users me-2"></i>My Guests
                    </a>
                </div>
            </div>

            <!-- Properties Preview -->
            <div class="glass-card p-4 flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-home me-2 text-primary"></i>My Properties</h5>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                </div>

                <?php if (empty($properties)): ?>
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-home fa-2x mb-2 opacity-25"></i>
                        <p class="small">No properties yet. <a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>">Add one!</a></p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                    <?php foreach (array_slice($properties, 0, 4) as $p): ?>
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background:var(--bg-secondary, #f8f8f8);">
                            <?php
                                $rawImg = $p['image_url'] ?? '';
                            $img = $rawImg !== ''
                                ? (preg_match('#^https?://#i', $rawImg) ? $rawImg : $imageBase . '/' . ltrim($rawImg, '/'))
                                : $imageBase . '/property1.jpg';
                            ?>
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES) ?>" alt="" class="rounded-2 object-fit-cover" style="width:50px;height:50px;">
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold small text-truncate"><?= htmlspecialchars($p['title'] ?? '', ENT_QUOTES) ?></div>
                                <div class="text-muted" style="font-size:.75rem;">₹<?= number_format((float)($p['price_per_night'] ?? 0), 0) ?>/night</div>
                            </div>
                            <span class="badge <?= ($p['is_active'] ?? 0) ? 'bg-success' : 'bg-secondary' ?>" style="font-size:.7rem;">
                                <?= ($p['is_active'] ?? 0) ? 'Live' : 'Inactive' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>
</section>
