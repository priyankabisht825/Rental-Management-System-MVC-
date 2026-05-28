<?php
$guests  = $pageData['guests']  ?? [];
$bookingRequests = $pageData['booking_requests'] ?? [];
$message = $pageData['message'] ?? '';
?>

<?php if ($message): ?>
<div class="rs-toast alert <?= str_contains($message, 'blocked') ? 'alert-warning' : 'alert-success' ?> d-flex align-items-center gap-2 shadow">
    <span><?= str_contains($message, 'blocked') ? '<i class="fas fa-ban me-1"></i>' : '<i class="fas fa-circle-check me-1"></i>' ?></span>
    <?= htmlspecialchars($message, ENT_QUOTES) ?>
</div>
<?php endif; ?>

<section class="pt-5 mt-5">
    <div class="container pt-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold display-5">My Guests</h1>
                <p class="text-muted mb-0">All guests who have booked your properties.</p>
            </div>
            <a href="<?= htmlspecialchars($hostPageUrl('my-earnings'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-primary">
                <i class="fas fa-sack-dollar me-1"></i> My Earnings
            </a>
        </div>

        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1">Booking Requests</h4>
                    <p class="text-muted small mb-0">Approve user requests to confirm bookings.</p>
                </div>
                <span class="badge bg-warning text-dark rounded-pill"><?= count($bookingRequests) ?> Pending</span>
            </div>

            <?php if (empty($bookingRequests)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-calendar-check fa-2x mb-2 d-block"></i>
                    No pending booking requests.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Booking</th>
                                <th>Guest</th>
                                <th>Property</th>
                                <th>Dates</th>
                                <th>Amount</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($bookingRequests as $request): ?>
                            <tr>
                                <td class="fw-semibold">#<?= (int)$request['booking_id'] ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($request['guest_name'], ENT_QUOTES) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($request['guest_email'], ENT_QUOTES) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($request['property_title'], ENT_QUOTES) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($request['location'], ENT_QUOTES) ?></div>
                                </td>
                                <td class="small">
                                    <?= date('d M Y', strtotime($request['check_in'])) ?>
                                    <i class="fas fa-arrow-right mx-1 text-muted" style="font-size:.7rem;"></i>
                                    <?= date('d M Y', strtotime($request['check_out'])) ?>
                                </td>
                                <td class="fw-bold text-primary">₹<?= number_format((float)$request['total_amount'], 0) ?></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-guests'), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="booking_id" value="<?= (int)$request['booking_id'] ?>">
                                            <input type="hidden" name="booking_action" value="approve">
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill">
                                                <i class="fas fa-check me-1"></i>Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-guests'), ENT_QUOTES, 'UTF-8') ?>"
                                              onsubmit="return confirm('Reject this booking request?')">
                                            <input type="hidden" name="booking_id" value="<?= (int)$request['booking_id'] ?>">
                                            <input type="hidden" name="booking_action" value="reject">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if (empty($guests)): ?>
            <div class="glass-card p-5 text-center">
                <span style="font-size:3rem;"><i class="fas fa-users me-1"></i></span>
                <h4 class="fw-bold mt-3">No guests yet</h4>
                <p class="text-muted">Once guests book your properties, they will appear here.</p>
            </div>
        <?php else: ?>

            <!-- Summary -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="glass-card p-3 text-center">
                        <div class="fw-bold fs-4"><?= count($guests) ?></div>
                        <div class="text-muted small">Total Guests</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card p-3 text-center">
                        <div class="fw-bold fs-4 text-danger"><?= count(array_filter($guests, fn($g) => (int)$g['is_blocked'] === 1)) ?></div>
                        <div class="text-muted small">Blocked</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card p-3 text-center">
                        <div class="fw-bold fs-4 text-success"><?= array_sum(array_column($guests, 'total_bookings')) ?></div>
                        <div class="text-muted small">Total Bookings</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="glass-card p-3 text-center">
                        <div class="fw-bold fs-4 text-primary">₹<?= number_format(array_sum(array_column($guests, 'total_spent')), 0) ?></div>
                        <div class="text-muted small">Total Revenue</div>
                    </div>
                </div>
            </div>

            <!-- Guests Table -->
            <div class="glass-card p-3 table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Guest</th>
                            <th>Contact</th>
                            <th>Properties Booked</th>
                            <th>Bookings</th>
                            <th>Total Spent</th>
                            <th>Last Booking</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($guests as $i => $g): ?>
                        <?php $isBlocked = (int)$g['is_blocked'] === 1; ?>
                        <tr class="<?= $isBlocked ? 'table-danger' : '' ?>">
                            <td class="ps-3 text-muted small"><?= $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                         style="width:36px;height:36px;font-size:14px;">
                                        <?= strtoupper(substr($g['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($g['name'], ENT_QUOTES) ?></div>
                                        <?php if ($isBlocked): ?>
                                            <span class="badge bg-danger" style="font-size:10px;">Blocked</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><?= htmlspecialchars($g['email'], ENT_QUOTES) ?></div>
                                <?php if ($g['phone']): ?>
                                <div class="text-muted small"><?= htmlspecialchars($g['phone'], ENT_QUOTES) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small text-muted" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                                     title="<?= htmlspecialchars($g['properties_booked'] ?? '', ENT_QUOTES) ?>">
                                    <?= htmlspecialchars($g['properties_booked'] ?? '—', ENT_QUOTES) ?>
                                </div>
                            </td>
                            <td class="text-center fw-semibold"><?= (int)$g['total_bookings'] ?></td>
                            <td class="fw-bold text-success">₹<?= number_format((float)$g['total_spent'], 0) ?></td>
                            <td class="text-muted small">
                                <?= $g['last_booking'] ? date('d M Y', strtotime($g['last_booking'])) : '—' ?>
                            </td>
                            <td>
                                <?php if ($isBlocked): ?>
                                    <span class="badge bg-danger">Blocked</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                                <form method="POST" action="<?= htmlspecialchars($hostPageUrl('my-guests'), ENT_QUOTES, 'UTF-8') ?>"
                                      onsubmit="return confirm('<?= $isBlocked ? 'Unblock this guest?' : 'Block this guest? They will not be able to login.' ?>')">
                                    <input type="hidden" name="guest_id"     value="<?= (int)$g['user_id'] ?>">
                                    <input type="hidden" name="guest_action" value="<?= $isBlocked ? 'unblock' : 'block' ?>">
                                    <button type="submit"
                                            class="btn btn-sm <?= $isBlocked ? 'btn-outline-success' : 'btn-outline-danger' ?> d-inline-flex align-items-center gap-1">
                                        <?php if ($isBlocked): ?>
                                            <i class="fas fa-unlock"></i> Unblock
                                        <?php else: ?>
                                            <i class="fas fa-ban"></i> Block
                                        <?php endif; ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-muted small px-1">
                Showing <?= count($guests) ?> unique guest(s).
                <span class="text-danger ms-2"><i class="fas fa-triangle-exclamation me-1"></i>️ Blocking a guest will prevent them from logging in to the platform.</span>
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
    to   { opacity: 1; transform: translateX(0); }
}
</style>
<script>
// Auto-dismiss toast after 4s
setTimeout(() => {
    const t = document.querySelector('.rs-toast');
    if (t) t.style.display = 'none';
}, 4000);
</script>
