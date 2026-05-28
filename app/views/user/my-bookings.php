<?php
$bookings      = $pageData['bookings'] ?? [];
$reviewSuccess = isset($_GET['review_success']);
$reviewError   = $_GET['review_error']  ?? '';
$cancelSuccess = isset($_GET['cancel_success']);
$cancelError   = $_GET['cancel_error']  ?? '';
?>

<div class="container py-5 mt-3">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item active">My Bookings</li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold mb-1">My Bookings</h2>
            <p class="text-muted mb-0">Track and manage all your property bookings.</p>
        </div>
    </div>

    <!-- Flash messages -->
    <?php if ($cancelSuccess): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            Booking cancelled successfully. The dates are now available for others.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($cancelError): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= htmlspecialchars(urldecode($cancelError), ENT_QUOTES) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($reviewSuccess): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-star text-warning me-2"></i>
            <strong>Review submitted!</strong> Thank you for your feedback.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($reviewError): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= htmlspecialchars(urldecode($reviewError), ENT_QUOTES) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <div class="glass-card p-5 text-center">
            <i class="fas fa-calendar-xmark fa-3x text-muted mb-3 d-block"></i>
            <h4 class="fw-bold">No Bookings Yet</h4>
            <p class="text-muted">You haven't made any bookings yet.</p>
            <a href="<?= $userPageUrl('grid-listing') ?>" class="btn btn-premium btn-primary-premium px-4">
                Browse Properties
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($bookings as $b):
                $img       = !empty($b['image_url']) ? $b['image_url'] : ($imageBase . '/property1.jpg');
                $status    = $b['status'] ?? 'pending';
                $bookingId = (int) $b['booking_id'];
                $propId    = (int) $b['property_id'];
                $hasReview = (bool) ($b['has_review'] ?? false);

                $canCancel = in_array($status, ['confirmed', 'pending'], true);
                $canReview = ($status === 'completed' && !$hasReview);
                $isPending = ($status === 'pending');

                $statusConfig = match($status) {
                    'confirmed'  => ['class' => 'bg-success',          'icon' => 'fa-check-circle',   'label' => 'Confirmed'],
                    'pending'    => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock',          'label' => 'Pending Host Approval'],
                    'cancelled'  => ['class' => 'bg-danger',            'icon' => 'fa-times-circle',   'label' => 'Cancelled'],
                    'completed'  => ['class' => 'bg-secondary',         'icon' => 'fa-flag-checkered', 'label' => 'Completed'],
                    default      => ['class' => 'bg-light text-dark',   'icon' => 'fa-circle',         'label' => ucfirst($status)],
                };
            ?>
            <div class="col-lg-6">
                <div class="glass-card p-4 h-100 d-flex flex-column">

                    <!-- Property info -->
                    <div class="d-flex gap-3 mb-3">
                        <img src="<?= htmlspecialchars($img, ENT_QUOTES) ?>"
                             class="rounded-3 flex-shrink-0"
                             style="width:100px;height:80px;object-fit:cover;" alt="">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                <h6 class="fw-bold mb-1">
                                    <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $propId]), ENT_QUOTES, 'UTF-8') ?>"
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($b['property_title'] ?? '', ENT_QUOTES) ?>
                                    </a>
                                </h6>
                                <span class="badge <?= $statusConfig['class'] ?> flex-shrink-0">
                                    <i class="fa <?= $statusConfig['icon'] ?> me-1"></i>
                                    <?= $statusConfig['label'] ?>
                                </span>
                            </div>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?= htmlspecialchars($b['location'] ?? '', ENT_QUOTES) ?>
                            </p>
                            <p class="small mb-0">
                                <i class="fas fa-calendar me-1 text-primary"></i>
                                <?= htmlspecialchars($b['check_in'] ?? '', ENT_QUOTES) ?>
                                <i class="fas fa-arrow-right mx-1 text-muted" style="font-size:.7rem;"></i>
                                <?= htmlspecialchars($b['check_out'] ?? '', ENT_QUOTES) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Amount + Booking ID -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                        <div>
                            <span class="text-muted small d-block">Total Amount</span>
                            <span class="fw-bold text-primary">
                                ₹<?= number_format((float)($b['total_amount'] ?? 0), 2) ?>
                            </span>
                        </div>
                        <div class="text-end">
                            <span class="text-muted small d-block">Booking #<?= $bookingId ?></span>
                            <small class="text-muted">
                                <?= date('M j, Y', strtotime($b['booked_at'] ?? 'now')) ?>
                            </small>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="mt-auto d-flex flex-wrap gap-2">

                        <?php if ($isPending): ?>
                        <!-- Pending → Complete Payment button -->
                        <span class="badge bg-light text-warning border border-warning px-3 py-2 rounded-pill">
                            <i class="fas fa-hourglass-half me-1"></i>Waiting for host approval
                        </span>
                        <?php endif; ?>

                        <?php if ($canCancel): ?>
                        <!-- Cancel button -->
                        <button type="button"
                                class="btn btn-sm btn-outline-danger rounded-pill <?= $isPending ? '' : 'flex-grow-1' ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#cancelModal<?= $bookingId ?>">
                            <i class="fas fa-times me-1"></i>Cancel Booking
                        </button>
                        <?php endif; ?>

                        <?php if ($canReview): ?>
                        <!-- Write Review button -->
                        <button type="button"
                                class="btn btn-sm btn-warning rounded-pill flex-grow-1"
                                data-bs-toggle="modal"
                                data-bs-target="#reviewModal<?= $bookingId ?>">
                            <i class="fas fa-star me-1"></i>Write a Review
                        </button>
                        <?php endif; ?>

                        <?php if ($status === 'completed' && $hasReview): ?>
                        <div class="w-100 text-center">
                            <span class="badge bg-light text-success border border-success px-3 py-2 rounded-pill">
                                <i class="fas fa-star text-warning me-1"></i>Review Submitted
                            </span>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <?php if ($canCancel): ?>
            <!-- Cancel Confirmation Modal -->
            <div class="modal fade" id="cancelModal<?= $bookingId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content" style="border-radius:1rem;">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>Cancel Booking?
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body pt-2">
                            <p class="text-muted small mb-1">
                                <strong><?= htmlspecialchars($b['property_title'] ?? '', ENT_QUOTES) ?></strong>
                            </p>
                            <p class="text-muted small mb-3">
                                <?= htmlspecialchars($b['check_in'] ?? '', ENT_QUOTES) ?>
                                → <?= htmlspecialchars($b['check_out'] ?? '', ENT_QUOTES) ?>
                            </p>
                            <p class="small text-danger mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                This action cannot be undone. The dates will be released for others to book.
                            </p>
                            <form method="POST" action="<?= htmlspecialchars($userPageUrl('cancel-booking'), ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill flex-grow-1"
                                            data-bs-dismiss="modal">Keep It</button>
                                    <button type="submit" class="btn btn-danger rounded-pill flex-grow-1">
                                        <i class="fas fa-times me-1"></i>Yes, Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($canReview): ?>
            <!-- Review Modal -->
            <div class="modal fade" id="reviewModal<?= $bookingId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius:1rem;">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-star text-warning me-2"></i>Write a Review
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small mb-3">
                                Property: <strong><?= htmlspecialchars($b['property_title'] ?? '', ENT_QUOTES) ?></strong>
                            </p>
                            <form method="POST"
                                  action="<?= htmlspecialchars($userPageUrl('submit-review'), ENT_QUOTES, 'UTF-8') ?>"
                                  id="reviewForm<?= $bookingId ?>">
                                <input type="hidden" name="booking_id"  value="<?= $bookingId ?>">
                                <input type="hidden" name="property_id" value="<?= $propId ?>">

                                <!-- Star Rating -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Rating <span class="text-danger">*</span>
                                    </label>
                                    <div class="d-flex gap-2 fs-2" id="starGroup<?= $bookingId ?>">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <i class="fas fa-star star-icon text-muted"
                                               data-val="<?= $s ?>"
                                               data-group="<?= $bookingId ?>"
                                               style="cursor:pointer;"
                                               title="<?= $s ?> star<?= $s > 1 ? 's' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" name="rating"
                                           id="ratingVal<?= $bookingId ?>" value="0">
                                    <small class="text-danger d-none" id="ratingErr<?= $bookingId ?>">
                                        Please select a rating.
                                    </small>
                                </div>

                                <!-- Review Text -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        Your Experience <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="review_text" class="form-control" rows="4"
                                              placeholder="Share your experience with this property…"
                                              required minlength="10" maxlength="1000"></textarea>
                                    <div class="form-text">Minimum 10 characters.</div>
                                </div>

                                <div class="d-flex gap-2 justify-content-end">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                                            data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning rounded-pill fw-semibold px-4">
                                        <i class="fas fa-paper-plane me-1"></i>Submit Review
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.star-icon.lit { color: #f59e0b !important; }
</style>

<script>
(function () {
    document.querySelectorAll('.star-icon').forEach(function (star) {
        var group = star.dataset.group;
        var val   = parseInt(star.dataset.val);

        star.addEventListener('mouseenter', function () {
            getStars(group).forEach(function (s, i) {
                s.classList.toggle('lit', i < val);
            });
        });
        star.addEventListener('mouseleave', function () {
            var selected = parseInt(document.getElementById('ratingVal' + group).value || '0');
            getStars(group).forEach(function (s, i) {
                s.classList.toggle('lit', i < selected);
            });
        });
        star.addEventListener('click', function () {
            document.getElementById('ratingVal' + group).value = val;
            getStars(group).forEach(function (s, i) {
                s.classList.toggle('lit', i < val);
            });
            var err = document.getElementById('ratingErr' + group);
            if (err) err.classList.add('d-none');
        });
    });

    function getStars(group) {
        return Array.from(document.querySelectorAll('.star-icon[data-group="' + group + '"]'));
    }

    document.querySelectorAll('[id^="reviewForm"]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var gid   = form.id.replace('reviewForm', '');
            var input = document.getElementById('ratingVal' + gid);
            var err   = document.getElementById('ratingErr' + gid);
            if (!input || parseInt(input.value) < 1) {
                e.preventDefault();
                if (err) err.classList.remove('d-none');
            }
        });
    });
})();
</script>
