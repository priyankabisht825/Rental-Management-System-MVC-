<?php
$booking  = $pageData['booking']  ?? [];
$error    = $pageData['error']    ?? '';
$bookingId = $booking['booking_id'] ?? 0;
?>

<div class="container py-5 mt-3">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('home') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= $userPageUrl('grid-listing') ?>">Properties</a></li>
            <?php if (!empty($booking['property_id'])): ?>
            <li class="breadcrumb-item">
                <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $booking['property_id']]), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($booking['property_title'] ?? 'Property', ENT_QUOTES) ?>
                </a>
            </li>
            <?php endif; ?>
            <li class="breadcrumb-item active">Payment</li>
        </ol>
    </nav>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-7">
            <div class="glass-card p-4 p-lg-5">
                <h3 class="fw-bold mb-1"><i class="fas fa-credit-card me-2 text-primary"></i>Dummy Payment</h3>
                <p class="text-muted mb-4 small">This is a demo payment — no real transaction will occur.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
                <?php endif; ?>

                <!-- Payment Method Tabs -->
                <ul class="nav nav-tabs nav-tabs-premium mb-4" id="payTabs" role="tablist">
                    <li class="nav-item w-50" role="presentation">
                        <button class="nav-link active w-100" data-bs-toggle="tab" data-bs-target="#cardTab" type="button">
                            <i class="fas fa-credit-card me-2"></i>Card
                        </button>
                    </li>
                    <li class="nav-item w-50" role="presentation">
                        <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#upiTab" type="button">
                            <i class="fas fa-mobile me-2"></i>UPI
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Card Payment -->
                    <div class="tab-pane fade show active" id="cardTab">
                        <form method="POST" action="<?= htmlspecialchars($userPageUrl('payment', ['booking_id' => (int) $bookingId]), ENT_QUOTES, 'UTF-8') ?>" class="needs-validation" novalidate>
                            <input type="hidden" name="method" value="card">
                            <div class="mb-3">
                                <label class="form-label fw-600">Cardholder Name</label>
                                <input type="text" class="form-control form-control-premium" placeholder="John Doe"
                                       name="card_name" required>
                                <div class="invalid-feedback">Required.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-600">Card Number</label>
                                <input type="text" class="form-control form-control-premium" placeholder="1234 5678 9012 3456"
                                       maxlength="19" name="card_number" required
                                       oninput="this.value=this.value.replace(/[^0-9]/g,'').replace(/(.{4})/g,'$1 ').trim()">
                                <div class="invalid-feedback">Required.</div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="form-label fw-600">Expiry Date</label>
                                    <input type="text" class="form-control form-control-premium" placeholder="MM/YY"
                                           maxlength="5" name="expiry" required
                                           oninput="this.value=this.value.replace(/[^0-9\/]/g,'')">
                                    <div class="invalid-feedback">Required.</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-600">CVV</label>
                                    <input type="password" class="form-control form-control-premium" placeholder="•••"
                                           maxlength="3" name="cvv" required>
                                    <div class="invalid-feedback">Required.</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                                <i class="fas fa-lock me-2"></i>Pay ₹<?= number_format((float)($booking['total_amount'] ?? 0), 2) ?>
                            </button>
                        </form>
                    </div>

                    <!-- UPI Payment -->
                    <div class="tab-pane fade" id="upiTab">
                        <form method="POST" action="<?= htmlspecialchars($userPageUrl('payment', ['booking_id' => (int) $bookingId]), ENT_QUOTES, 'UTF-8') ?>" class="needs-validation" novalidate>
                            <input type="hidden" name="method" value="upi">
                            <div class="text-center mb-4">
                                <div class="p-4 rounded-4 d-inline-block" style="background:rgba(99,102,241,0.08);">
                                    <i class="fas fa-mobile-alt fa-3x text-primary mb-3 d-block"></i>
                                    <p class="text-muted small mb-0">Scan QR or enter UPI ID</p>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-600">UPI ID</label>
                                <input type="text" class="form-control form-control-premium" placeholder="yourname@upi"
                                       name="upi_id" required>
                                <div class="invalid-feedback">Please enter UPI ID.</div>
                            </div>
                            <button type="submit" class="btn btn-premium btn-primary-premium w-100 py-3">
                                <i class="fas fa-lock me-2"></i>Pay ₹<?= number_format((float)($booking['total_amount'] ?? 0), 2) ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Summary Sidebar -->
        <div class="col-lg-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Booking Summary</h5>
                <?php
                $img = !empty($booking['image_url']) ? $booking['image_url'] : ($imageBase . '/property1.jpg');
                ?>
                <img src="<?= htmlspecialchars($img, ENT_QUOTES) ?>"
                     class="w-100 rounded-3 mb-3" style="height:150px;object-fit:cover;" alt="">
                <h6 class="fw-bold"><?= htmlspecialchars($booking['property_title'] ?? '', ENT_QUOTES) ?></h6>
                <p class="text-muted small mb-3">
                    <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($booking['location'] ?? '', ENT_QUOTES) ?>
                </p>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small">Check-in</td>
                        <td class="fw-bold small"><?= htmlspecialchars($booking['check_in'] ?? '', ENT_QUOTES) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Check-out</td>
                        <td class="fw-bold small"><?= htmlspecialchars($booking['check_out'] ?? '', ENT_QUOTES) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Booking ID</td>
                        <td class="fw-bold small">#<?= $bookingId ?></td>
                    </tr>
                    <tr><td colspan="2"><hr class="my-2"></td></tr>
                    <tr>
                        <td class="fw-bold">Total</td>
                        <td class="fw-bold text-primary">₹<?= number_format((float)($booking['total_amount'] ?? 0), 2) ?></td>
                    </tr>
                </table>
            </div>
            <div class="glass-card p-3 mt-3 text-center">
                <i class="fas fa-shield-halved text-success me-2"></i>
                <small class="text-muted">Secure dummy payment — no real charge</small>
            </div>
        </div>
    </div>
</div>
