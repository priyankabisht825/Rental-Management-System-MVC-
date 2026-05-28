<?php
$bookings = $pageData['bookings'] ?? [];
$message  = $pageData['message']  ?? '';

$pendingCount   = count(array_filter($bookings, fn($b) => ($b['status'] ?? '') === 'pending'));
$confirmedCount = count(array_filter($bookings, fn($b) => in_array($b['status'] ?? '', ['confirmed', 'completed'], true)));
$cancelledCount = count(array_filter($bookings, fn($b) => ($b['status'] ?? '') === 'cancelled'));

function hostBookingBadge(string $status): string {
    return match ($status) {
        'pending'   => '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending Request</span>',
        'confirmed' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Confirmed</span>',
        'completed' => '<span class="badge bg-primary"><i class="fas fa-flag-checkered me-1"></i>Completed</span>',
        'cancelled' => '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Cancelled</span>',
        default     => '<span class="badge bg-secondary">' . htmlspecialchars(ucfirst($status), ENT_QUOTES) . '</span>',
    };
}
?>

<?php if ($message): ?>
<div class="rs-toast alert <?= str_contains($message, 'Could not') ? 'alert-danger' : 'alert-success' ?> d-flex align-items-center gap-2 shadow">
    <i class="fa <?= str_contains($message, 'Could not') ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
    <?= htmlspecialchars($message, ENT_QUOTES) ?>
</div>
<?php endif; ?>

<section class="pt-5 mt-5">
    <div class="container pt-5">
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
            <div>
                <h1 class="fw-bold display-5">My Bookings</h1>
                <p class="text-muted mb-0">Approve booking requests and track confirmed stays.</p>
            </div>
            <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary">
                My Properties
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="glass-card p-3 text-center">
                    <div class="fw-bold fs-4"><?= count($bookings) ?></div>
                    <div class="text-muted small">Total Bookings</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-3 text-center">
                    <div class="fw-bold fs-4 text-warning"><?= $pendingCount ?></div>
                    <div class="text-muted small">Pending Requests</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-3 text-center">
                    <div class="fw-bold fs-4 text-success"><?= $confirmedCount ?></div>
                    <div class="text-muted small">Confirmed / Completed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card p-3 text-center">
                    <div class="fw-bold fs-4 text-danger"><?= $cancelledCount ?></div>
                    <div class="text-muted small">Cancelled</div>
                </div>
            </div>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="glass-card p-5 text-center">
                <i class="fas fa-calendar-xmark fa-3x text-muted mb-3 d-block"></i>
                <h4 class="fw-bold">No bookings yet</h4>
                <p class="text-muted">When users request your properties, bookings will appear here.</p>
            </div>
        <?php else: ?>
            <div class="glass-card p-3 table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Booking</th>
                            <th>Property</th>
                            <th>Guest</th>
                            <th>Dates</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Requested On</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <?php $status = (string)($b['status'] ?? 'pending'); ?>
                        <tr>
                            <td class="ps-3 fw-semibold">#<?= (int)$b['booking_id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($b['property_title'] ?? '', ENT_QUOTES) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($b['location'] ?? '', ENT_QUOTES) ?></div>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($b['guest_name'] ?? '', ENT_QUOTES) ?></td>
                            <td class="small">
                                <?= date('d M Y', strtotime($b['check_in'])) ?>
                                <i class="fas fa-arrow-right mx-1 text-muted" style="font-size:.7rem;"></i>
                                <?= date('d M Y', strtotime($b['check_out'])) ?>
                            </td>
                            <td class="fw-bold text-primary">₹<?= number_format((float)($b['total_amount'] ?? 0), 0) ?></td>
                            <td><?= hostBookingBadge($status) ?></td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($b['booked_at'])) ?></td>
                            <td class="text-end pe-3">
                                <?php if ($status === 'pending' || $status === 'confirmed'): ?>
                                    <div class="d-inline-flex gap-2 flex-wrap">
                                        <?php if ($status === 'pending'): ?>
                                        <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                                            <input type="hidden" name="booking_action" value="approve">
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill">
                                                <i class="fas fa-check me-1"></i>Approve
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>"
                                              onsubmit="return confirm('Cancel this booking? Guest will be refunded.')">
                                            <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                                            <input type="hidden" name="booking_action" value="cancel">
                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill">
                                                <i class="fas fa-times me-1"></i>Cancel & Refund
                                            </button>
                                        </form>
                                    </div>
                                <?php elseif ($status === 'cancelled' && !empty($b['payment_id'])): ?>
                                    <?php if (empty($b['refund_id'])): ?>
                                        <a href="<?= htmlspecialchars($hostPageUrl('refund', ['booking_id' => (int) $b['booking_id']]), ENT_QUOTES, 'UTF-8') ?>"
                                           class="btn btn-sm btn-warning rounded-pill">
                                            <i class="fas fa-rotate-left me-1"></i>Refund
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Refunded</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small">No action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.rs-toast {
    position: fixed;
    top: 90px;
    right: 20px;
    z-index: 9999;
    min-width: 280px;
    animation: slideIn .3s ease;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(40px); }
    to { opacity: 1; transform: translateX(0); }
}
</style>
<script>
setTimeout(function () {
    var toast = document.querySelector('.rs-toast');
    if (toast) toast.style.display = 'none';
}, 4000);
</script>
