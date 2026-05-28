<?php
$bookings      = $pageData['bookings']       ?? [];
$totalEarned   = $pageData['total_earned']   ?? 0;
$totalBookings = $pageData['total_bookings'] ?? 0;
$confirmed     = $pageData['confirmed']      ?? 0;
$pending       = $pageData['pending']        ?? 0;

function earningBadge(string $status): string {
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
    <div class="container pt-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold display-5">My Earnings</h1>
                <p class="text-muted mb-0">Revenue from your listed properties.</p>
            </div>
            <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary">
                ← My Properties
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-3">
                <div class="glass-card p-4 text-center h-100">
                    <div class="fs-1 mb-2"><i class="fas fa-sack-dollar me-1"></i></div>
                    <div class="fw-bold fs-4 text-success">₹<?= number_format($totalEarned, 0) ?></div>
                    <div class="text-muted small">Total Earned</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-4 text-center h-100">
                    <div class="fs-1 mb-2"><i class="fas fa-box me-1"></i></div>
                    <div class="fw-bold fs-4"><?= $totalBookings ?></div>
                    <div class="text-muted small">Total Bookings</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-4 text-center h-100">
                    <div class="fs-1 mb-2"><i class="fas fa-circle-check me-1"></i></div>
                    <div class="fw-bold fs-4 text-primary"><?= $confirmed ?></div>
                    <div class="text-muted small">Confirmed / Completed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-4 text-center h-100">
                    <div class="fs-1 mb-2"><i class="fas fa-hourglass-half me-1"></i></div>
                    <div class="fw-bold fs-4 text-warning"><?= $pending ?></div>
                    <div class="text-muted small">Pending</div>
                </div>
            </div>
        </div>

        <!-- Bookings Table -->
        <?php if (empty($bookings)): ?>
            <div class="glass-card p-5 text-center">
                <i class="fas fa-inbox fa-3x opacity-25"></i>
                <h4 class="fw-bold mt-3">No bookings yet</h4>
                <p class="text-muted">When guests book your properties, their details will appear here.</p>
            </div>
        <?php else: ?>
            <div class="glass-card p-3 table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Property</th>
                            <th>Guest</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Booked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $i => $b): ?>
                        <tr>
                            <td class="ps-3 text-muted small"><?= $i + 1 ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($b['property_title'], ENT_QUOTES) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($b['location'], ENT_QUOTES) ?></div>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($b['guest_name'], ENT_QUOTES) ?></td>
                            <td><?= date('d M Y', strtotime($b['check_in'])) ?></td>
                            <td><?= date('d M Y', strtotime($b['check_out'])) ?></td>
                            <td class="fw-bold text-success">₹<?= number_format((float)$b['total_amount'], 0) ?></td>
                            <td>
                                <?php if ($b['payment_method']): ?>
                                    <span class="badge bg-light text-dark border text-capitalize">
                                        <?= htmlspecialchars($b['payment_method'], ENT_QUOTES) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= earningBadge($b['status']) ?></td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($b['booked_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-muted small px-1">
                Showing <?= count($bookings) ?> booking(s) across all your properties.
            </div>
        <?php endif; ?>

    </div>
</section>
