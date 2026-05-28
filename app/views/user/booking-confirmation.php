<?php
$booking = $pageData['booking'] ?? [];
$propId  = (int)($booking['property_id'] ?? 0);
$status  = (string)($booking['status'] ?? 'pending');
$isPending = $status === 'pending';
?>
<div class="container py-5 mt-3">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('grid-listing') ?>">Properties</a></li>
            <?php if ($propId): ?>
            <li class="breadcrumb-item">
                <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $propId]), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($booking['property_title'] ?? 'Property', ENT_QUOTES) ?>
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= htmlspecialchars($userPageUrl('booking', ['id' => (int) $propId]), ENT_QUOTES, 'UTF-8') ?>">Book Now</a>
            </li>
            <?php endif; ?>
            <li class="breadcrumb-item active">Confirmation</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="glass-card p-5 text-center">
                <div class="mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:90px;height:90px;background:<?= $isPending ? 'rgba(245,158,11,0.15)' : 'rgba(34,197,94,0.15)' ?>;">
                        <i class="fa <?= $isPending ? 'fa-clock' : 'fa-check-circle' ?> fa-3x <?= $isPending ? 'text-warning' : 'text-success' ?>"></i>
                    </div>
                    <h2 class="fw-bold"><?= $isPending ? 'Booking Request Sent!' : 'Booking Confirmed!' ?></h2>
                    <p class="text-muted">
                        <?= $isPending
                            ? 'Your request has been sent to the host. It will be confirmed after host approval.'
                            : 'Your booking has been approved and confirmed.' ?>
                    </p>
                </div>

                <div class="glass-card p-4 text-start mb-4" style="background:rgba(99,102,241,0.05);">
                    <h5 class="fw-bold mb-3">Booking Details</h5>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Booking ID</td>
                            <td class="fw-bold">#<?= $booking['booking_id'] ?? '' ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Property</td>
                            <td class="fw-bold"><?= htmlspecialchars($booking['property_title'] ?? '', ENT_QUOTES) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Location</td>
                            <td class="fw-bold"><?= htmlspecialchars($booking['location'] ?? '', ENT_QUOTES) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Check-in</td>
                            <td class="fw-bold"><?= htmlspecialchars($booking['check_in'] ?? '', ENT_QUOTES) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Check-out</td>
                            <td class="fw-bold"><?= htmlspecialchars($booking['check_out'] ?? '', ENT_QUOTES) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Amount</td>
                            <td class="fw-bold text-success">₹<?= number_format((float)($booking['total_amount'] ?? 0), 2) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td><span class="badge <?= $isPending ? 'bg-warning text-dark' : 'bg-success' ?>"><?= $isPending ? 'Pending Host Approval' : 'Confirmed' ?></span></td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="<?= $userPageUrl('my-bookings') ?>" class="btn btn-premium btn-primary-premium px-4 py-2">
                        <i class="fas fa-list me-2"></i>My Bookings
                    </a>
                    <a href="<?= $userPageUrl('grid-listing') ?>" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                        <i class="fas fa-search me-2"></i>Browse More
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

