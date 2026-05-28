<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) { return; }
$bookings     = $pageData['bookings'] ?? [];
$stats        = $pageData['stats']    ?? [];
$editMsg      = $_GET['message']      ?? '';
$filterStatus = $_GET['filter_status'] ?? 'all';
$filterSearch = $_GET['search']        ?? '';
?>

<!-- Toast -->
<?php if ($editMsg): ?>
<div class="rs-toast alert <?= str_contains($editMsg, 'Error') ? 'alert-danger' : 'alert-success' ?> d-flex align-items-center gap-2 shadow">
  <span class="material-symbols-outlined"><?= str_contains($editMsg, 'Error') ? 'error' : 'check_circle' ?></span>
  <?= e($editMsg) ?>
</div>
<?php endif; ?>

<div class="p-4">

  <!-- Header -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <h2 class="fw-bold mb-1">Booking Management</h2>
      <p class="text-muted mb-0">
        <?= e($stats['pending'] ?? 0) ?> pending &nbsp;·&nbsp;
        <?= e($stats['confirmed'] ?? 0) ?> confirmed &nbsp;·&nbsp;
        Projected: <?= money($stats['projected_revenue'] ?? 0) ?>
      </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <?php foreach ([['Total', $stats['total'] ?? count($bookings), ''], ['Pending', $stats['pending'] ?? 0, 'text-warning'], ['Confirmed', $stats['confirmed'] ?? 0, 'text-success']] as [$lbl,$val,$cls]): ?>
      <div class="stat-card text-center px-3 py-2">
        <p class="section-label mb-0"><?= $lbl ?></p>
        <p class="fw-bold fs-5 mb-0 <?= $cls ?>"><?= $val ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Filters -->
  <div class="d-flex flex-column flex-sm-row gap-2 mb-4">
    <div class="input-group flex-grow-1" style="max-width:400px;">
      <span class="input-group-text"><span class="material-symbols-outlined" style="font-size:18px;">search</span></span>
      <input type="text" id="searchInput" class="form-control"
             placeholder="Search guest, property, or booking ID…"
             value="<?= e($filterSearch) ?>" oninput="applyFilters()">
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <?php foreach (['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val=>$label): ?>
      <button type="button" data-filter="<?= $val ?>" onclick="setFilter('<?= $val ?>')"
              class="btn btn-sm filter-btn <?= $filterStatus === $val ? 'btn-primary' : 'btn-outline-secondary' ?>">
        <?= $label ?>
      </button>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if (!$bookings): ?>
    <div class="alert alert-light border">No bookings found. Import seed data or create a booking.</div>
  <?php else: ?>

  <!-- Table -->
  <div class="table-wrapper">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="bookingsTable">
        <thead class="table-light">
          <tr>
            <th class="px-4 py-3 section-label">Guest</th>
            <th class="section-label">Property</th>
            <th class="section-label">Stay Dates</th>
            <th class="section-label">Amount</th>
            <th class="section-label">Status</th>
            <th class="section-label text-end pe-4">Actions</th>
          </tr>
        </thead>
        <tbody id="bookingsBody">
          <?php foreach ($bookings as $b):
            $nights = max(1, (int)((strtotime($b['check_out']) - strtotime($b['check_in'])) / 86400));
            $badgeMap = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','completed'=>'badge-completed','cancelled'=>'badge-cancelled'];
            $bc = $badgeMap[$b['status']] ?? '';
          ?>
          <tr class="booking-row" data-status="<?= e($b['status']) ?>"
              data-search="<?= e(strtolower($b['guest_name'].' '.$b['guest_email'].' '.$b['property_title'].' RS-'.$b['booking_id'])) ?>">

            <td class="ps-4">
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white bg-primary" style="width:38px;height:38px;font-size:.8rem;">
                  <?= e(initials($b['guest_name'])) ?>
                </div>
                <div>
                  <div class="fw-semibold small"><?= e($b['guest_name']) ?></div>
                  <div class="text-muted" style="font-size:.75rem;"><?= e($b['guest_email']) ?></div>
                </div>
              </div>
            </td>

            <td>
              <div class="small fw-semibold"><?= e($b['property_title']) ?></div>
              <div class="text-muted" style="font-size:.75rem;">ID: RS-<?= e($b['booking_id']) ?></div>
            </td>

            <td>
              <div class="small"><?= shortDate($b['check_in']) ?> → <?= shortDate($b['check_out']) ?></div>
              <div class="text-muted" style="font-size:.75rem;"><?= $nights ?> night<?= $nights>1?'s':'' ?></div>
            </td>

            <td>
              <div class="fw-semibold small"><?= money($b['total_amount']) ?></div>
              <div class="<?= $b['payment_status']==='success' ? 'text-success' : 'text-muted' ?>" style="font-size:.75rem;">
                <?= e(ucfirst($b['payment_status'])) ?> via <?= e($b['payment_method']) ?>
              </div>
            </td>

            <td>
              <span class="badge <?= $bc ?> rounded-pill"><?= e(ucfirst($b['status'])) ?></span>
            </td>

            <td class="pe-4 text-end">
              <div class="d-flex align-items-center justify-content-end gap-1">
                <button type="button" class="btn btn-sm btn-outline-primary"
                  onclick="openEditModal(<?= htmlspecialchars(json_encode([
                    'booking_id'=>$b['booking_id'],'guest_name'=>$b['guest_name'],
                    'property_title'=>$b['property_title'],'check_in'=>$b['check_in'],
                    'check_out'=>$b['check_out'],'total_amount'=>$b['total_amount'],'status'=>$b['status'],
                  ]),ENT_QUOTES) ?>)" title="Edit">
                  <span class="material-symbols-outlined" style="font-size:16px;">edit</span>
                </button>

                <?php if ($b['status']==='pending'): ?>
                <form method="POST" action="<?= htmlspecialchars(admin_page_url('bookings'), ENT_QUOTES, 'UTF-8') ?>" class="d-inline">
                  <input type="hidden" name="booking_action" value="status">
                  <input type="hidden" name="booking_id" value="<?= e($b['booking_id']) ?>">
                  <input type="hidden" name="new_status" value="confirmed">
                  <button type="submit" class="btn btn-sm btn-success">Approve</button>
                </form>
                <?php elseif ($b['status']==='confirmed'): ?>
                <form method="POST" action="<?= htmlspecialchars(admin_page_url('bookings'), ENT_QUOTES, 'UTF-8') ?>" class="d-inline">
                  <input type="hidden" name="booking_action" value="status">
                  <input type="hidden" name="booking_id" value="<?= e($b['booking_id']) ?>">
                  <input type="hidden" name="new_status" value="completed">
                  <button type="submit" class="btn btn-sm btn-primary">Complete</button>
                </form>
                <?php endif; ?>

                <?php if (in_array($b['status'], ['pending','confirmed'], true)): ?>
                <form method="POST" action="<?= htmlspecialchars(admin_page_url('bookings'), ENT_QUOTES, 'UTF-8') ?>" class="d-inline"
                      onsubmit="return confirm('Cancel booking RS-<?= e($b['booking_id']) ?>?')">
                  <input type="hidden" name="booking_action" value="status">
                  <input type="hidden" name="booking_id" value="<?= e($b['booking_id']) ?>">
                  <input type="hidden" name="new_status" value="cancelled">
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel">
                    <span class="material-symbols-outlined" style="font-size:16px;">cancel</span>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top bg-light">
      <small class="text-muted">Showing <span id="visibleCount"><?= count($bookings) ?></span> of <?= e($stats['total'] ?? count($bookings)) ?> bookings</small>
      <small class="text-muted">Projected: <?= money($stats['projected_revenue'] ?? 0) ?></small>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:1rem;">
      <div class="modal-header border-bottom">
        <div>
          <h5 class="modal-title fw-bold mb-0">Edit Booking</h5>
          <p id="modal_subtitle" class="text-muted small mb-0"></p>
        </div>
        <button type="button" class="btn-close" onclick="closeEditModal()"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" method="POST" action="<?= htmlspecialchars(admin_page_url('bookings'), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="booking_action" value="edit">
          <input type="hidden" name="booking_id" id="edit_booking_id">
          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label small text-muted">Check-in</label>
              <input type="date" name="check_in" id="edit_check_in" class="form-control" required>
            </div>
            <div class="col-6">
              <label class="form-label small text-muted">Check-out</label>
              <input type="date" name="check_out" id="edit_check_out" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small text-muted">Total Amount (₹)</label>
            <div class="input-group">
              <span class="input-group-text">₹</span>
              <input type="number" name="total_amount" id="edit_amount" class="form-control" required min="1" step="0.01">
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label small text-muted">Status</label>
            <select name="status" id="edit_status" class="form-select">
              <option value="pending">Pending</option>
              <option value="confirmed">Confirmed</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="closeEditModal()">Cancel</button>
            <button type="submit" class="btn btn-primary d-flex align-items-center gap-1">
              <span class="material-symbols-outlined" style="font-size:16px;">save</span> Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
