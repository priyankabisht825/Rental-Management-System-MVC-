<?php
$prop     = $pageData['property'] ?? [];
$error    = $pageData['error']    ?? '';
$propId   = $prop['property_id']  ?? 0;
$price    = (float)($prop['price_per_night'] ?? 0);
$today    = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
?>

<div class="container py-5 mt-3">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('grid-listing') ?>">Properties</a></li>
            <li class="breadcrumb-item"><a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $propId]), ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($prop['title'] ?? '', ENT_QUOTES) ?></a></li>
            <li class="breadcrumb-item active">Book Now</li>
        </ol>
    </nav>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-7">
            <div class="glass-card p-4 p-lg-5">
                <h3 class="fw-bold mb-4"><i class="fas fa-calendar-check me-2 text-primary"></i>Book Your Stay</h3>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= htmlspecialchars($userPageUrl('booking', ['id' => (int) $propId]), ENT_QUOTES, 'UTF-8') ?>" class="needs-validation" novalidate>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label fw-600">Check-in Date</label>
                            <input type="date" name="check_in" id="checkIn"
                                   class="form-control form-control-premium"
                                   min="<?= $today ?>"
                                   value="<?= htmlspecialchars($_POST['check_in'] ?? $today, ENT_QUOTES) ?>"
                                   required onchange="calcTotal()">
                            <div class="invalid-feedback">Please select check-in date.</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-600">Check-out Date</label>
                            <input type="date" name="check_out" id="checkOut"
                                   class="form-control form-control-premium"
                                   min="<?= $tomorrow ?>"
                                   value="<?= htmlspecialchars($_POST['check_out'] ?? $tomorrow, ENT_QUOTES) ?>"
                                   required onchange="calcTotal()">
                            <div class="invalid-feedback">Please select check-out date.</div>
                        </div>
                    </div>

                    <!-- Price Summary -->
                    <div class="glass-card p-4 mb-4" style="background: rgba(99,102,241,0.05);">
                        <h5 class="fw-bold mb-3">Price Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Price per night</span>
                            <span class="fw-bold">₹<?= number_format($price, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Number of nights</span>
                            <span class="fw-bold" id="nightCount">1</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold fs-5">Total Amount</span>
                            <span class="fw-bold fs-5 text-primary" id="totalAmt">₹<?= number_format($price, 2) ?></span>
                        </div>
                        <input type="hidden" name="total_amount" id="totalInput" value="<?= $price ?>">
                    </div>

                    <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                        <i class="fas fa-paper-plane me-2"></i>Send Booking Request
                    </button>
                    <p class="text-muted small text-center mt-3 mb-0">
                        The host will review your request. Your booking is confirmed only after host approval.
                    </p>
                </form>
            </div>
        </div>

        <!-- Property Summary Sidebar -->
        <div class="col-lg-4">
            <div class="glass-card p-4">
                <?php
                $img = !empty($prop['image_url']) ? $prop['image_url'] : ($imageBase . '/property1.jpg');
                ?>
                <img src="<?= htmlspecialchars($img, ENT_QUOTES) ?>"
                     class="w-100 rounded-3 mb-3" style="height:180px;object-fit:cover;" alt="">
                <h5 class="fw-bold"><?= htmlspecialchars($prop['title'] ?? '', ENT_QUOTES) ?></h5>
                <p class="text-muted small mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    <?= htmlspecialchars($prop['location'] ?? '', ENT_QUOTES) ?>
                </p>
                <p class="text-primary fw-bold mb-0">₹<?= number_format($price, 2) ?> / night</p>
            </div>
        </div>
    </div>
</div>

<script>
const pricePerNight = <?= $price ?>;

function calcTotal() {
    const ci = document.getElementById('checkIn').value;
    const co = document.getElementById('checkOut').value;
    if (!ci || !co) return;
    const diff = (new Date(co) - new Date(ci)) / (1000 * 60 * 60 * 24);
    if (diff <= 0) {
        document.getElementById('nightCount').textContent = '—';
        document.getElementById('totalAmt').textContent = '—';
        document.getElementById('totalInput').value = '';
        return;
    }
    const total = diff * pricePerNight;
    document.getElementById('nightCount').textContent = diff;
    document.getElementById('totalAmt').textContent = '₹' + total.toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('totalInput').value = total.toFixed(2);
}
calcTotal();
</script>
