<?php
$booking = $pageData['booking'] ?? [];
$refund  = $pageData['refund']  ?? null;
$message = $pageData['message'] ?? '';

$bookingId  = (int)($booking['booking_id']    ?? 0);
$method     = (string)($booking['method']     ?? '');
$cardName   = (string)($booking['card_name']  ?? '');
$cardNumber = (string)($booking['card_number'] ?? '');
$cardExpiry = (string)($booking['card_expiry'] ?? '');
$upiId      = (string)($booking['upi_id']     ?? '');
$amount     = (float)($booking['paid_amount'] ?? $booking['total_amount'] ?? 0);
$alreadyRefunded = !empty($refund) && ($refund['status'] ?? '') === 'processed';
?>

<div class="container py-5 mt-4" style="max-width:680px;">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>">My Bookings</a></li>
            <li class="breadcrumb-item active">Process Refund</li>
        </ol>
    </nav>

    <!-- Flash message -->
    <?php if ($message): ?>
        <div class="alert <?= str_contains($message, 'success') ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show">
            <i class="fa <?= str_contains($message, 'success') ? 'fa-circle-check' : 'fa-circle-exclamation' ?> me-2"></i>
            <?= htmlspecialchars($message, ENT_QUOTES) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Booking Summary Card -->
    <div class="glass-card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-file-invoice me-2 text-primary"></i>Booking Summary</h5>
        <div class="row g-2 small">
            <div class="col-6 text-muted">Booking #</div>
            <div class="col-6 fw-semibold">#<?= $bookingId ?></div>

            <div class="col-6 text-muted">Property</div>
            <div class="col-6 fw-semibold"><?= htmlspecialchars($booking['property_title'] ?? '', ENT_QUOTES) ?></div>

            <div class="col-6 text-muted">Guest</div>
            <div class="col-6 fw-semibold"><?= htmlspecialchars($booking['guest_name'] ?? '', ENT_QUOTES) ?></div>

            <div class="col-6 text-muted">Dates</div>
            <div class="col-6"><?= date('d M Y', strtotime($booking['check_in'])) ?> → <?= date('d M Y', strtotime($booking['check_out'])) ?></div>

            <div class="col-6 text-muted">Status</div>
            <div class="col-6"><span class="badge bg-danger">Cancelled</span></div>
        </div>
    </div>

    <!-- Payment / Refund Details Card -->
    <div class="glass-card p-4 mb-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-credit-card me-2 text-primary"></i>Payment Details</h5>

        <?php if (!$booking['payment_id']): ?>
            <div class="alert alert-warning mb-0">
                <i class="fas fa-triangle-exclamation me-2"></i>
                No payment was made for this booking. No refund needed.
            </div>
        <?php else: ?>
            <div class="row g-2 small mb-3">
                <div class="col-6 text-muted">Payment Method</div>
                <div class="col-6 fw-semibold text-capitalize">
                    <?php if ($method === 'card'): ?>
                        <i class="fas fa-credit-card me-1 text-primary"></i>Card
                    <?php elseif ($method === 'upi'): ?>
                        <i class="fas fa-mobile me-1 text-success"></i>UPI
                    <?php else: ?>
                        <?= htmlspecialchars($method, ENT_QUOTES) ?>
                    <?php endif; ?>
                </div>

                <?php if ($method === 'card'): ?>
                    <div class="col-6 text-muted">Cardholder Name</div>
                    <div class="col-6 fw-semibold"><?= htmlspecialchars($cardName ?: '—', ENT_QUOTES) ?></div>

                    <div class="col-6 text-muted">Card Number</div>
                    <div class="col-6 fw-semibold letter-spacing-1">
                        <i class="fas fa-lock text-muted me-1" style="font-size:.75rem;"></i>
                        <?= htmlspecialchars($cardNumber ?: '—', ENT_QUOTES) ?>
                    </div>

                    <div class="col-6 text-muted">Expiry</div>
                    <div class="col-6"><?= htmlspecialchars($cardExpiry ?: '—', ENT_QUOTES) ?></div>

                <?php elseif ($method === 'upi'): ?>
                    <div class="col-6 text-muted">UPI ID</div>
                    <div class="col-6 fw-semibold"><?= htmlspecialchars($upiId ?: '—', ENT_QUOTES) ?></div>
                <?php endif; ?>

                <div class="col-6 text-muted">Refund Amount</div>
                <div class="col-6 fw-bold text-success fs-5">₹<?= number_format($amount, 2) ?></div>
            </div>

            <?php if ($alreadyRefunded): ?>
                <div class="alert alert-success mb-0">
                    <i class="fas fa-circle-check me-2"></i>
                    Refund of <strong>₹<?= number_format((float)$refund['amount'], 2) ?></strong> processed on
                    <?= date('d M Y, h:i A', strtotime($refund['refunded_at'])) ?>.
                </div>
            <?php else: ?>
                <form method="POST" action="<?= htmlspecialchars($hostPageUrl('refund', ['booking_id' => (int) $bookingId]), ENT_QUOTES, 'UTF-8') ?>"
                      onsubmit="return confirm('Process refund of ₹<?= number_format($amount, 2) ?> to guest?')">
                    <button type="submit" class="btn btn-success w-100 py-3 fw-semibold">
                        <i class="fas fa-rotate-left me-2"></i>Process Refund of ₹<?= number_format($amount, 2) ?>
                    </button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <a href="<?= htmlspecialchars($hostPageUrl('my-bookings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary w-100">
        <i class="fas fa-arrow-left me-2"></i>Back to My Bookings
    </a>

</div>
