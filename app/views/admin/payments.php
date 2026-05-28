<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) { return; }
$payments = $pageData['payments'] ?? [];
$stats    = $pageData['stats']    ?? [];

// Stat cards with filter keys
$filterCards = [
  ['Total Revenue',  money($stats['revenue']??0),    'payments',        'all'],
  ['Pending',        money($stats['pending']??0),    'pending_actions', 'pending'],
  ['Transactions',   $stats['transactions']??0,      'receipt_long',    ''],
  ['Avg. Rate',      money($stats['avg_rate']??0),   'wallet',          ''],
];
$activeFilter = $_GET['filter'] ?? 'all';

// Filter payments list
$filteredPayments = ($activeFilter === 'all' || $activeFilter === '')
  ? $payments
  : array_values(array_filter($payments, fn($p) => ($p['status'] ?? '') === $activeFilter));
?>
<div class="p-4">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div>
      <h2 class="fw-bold mb-1">Financial Overview</h2>
      <p class="text-muted mb-0">Payment totals from payments, joined with bookings and properties.</p>
    </div>
  </div>

  <!-- Stat cards (clickable where filter applies) -->
  <div class="row g-3 mb-4">
    <?php foreach ($filterCards as [$lbl,$val,$icon,$fkey]): ?>
    <div class="col-6 col-md-3">
      <?php if ($fkey !== ''): ?>
      <a href="<?= htmlspecialchars(admin_page_url('payments', ['filter' => $fkey]), ENT_QUOTES, 'UTF-8') ?>"
         class="stat-card d-flex align-items-center gap-3 text-decoration-none <?= $activeFilter===$fkey ? 'border-primary border-2' : '' ?>"
         style="cursor:pointer;">
        <span class="material-symbols-outlined <?= $activeFilter===$fkey ? 'text-primary' : 'text-muted' ?>"><?= e($icon) ?></span>
        <div>
          <p class="section-label mb-0"><?= e($lbl) ?></p>
          <p class="fw-bold fs-5 mb-0 <?= $activeFilter===$fkey ? 'text-primary' : '' ?>"><?= e($val) ?></p>
        </div>
      </a>
      <?php else: ?>
      <div class="stat-card d-flex align-items-center gap-3">
        <span class="material-symbols-outlined text-muted"><?= e($icon) ?></span>
        <div>
          <p class="section-label mb-0"><?= e($lbl) ?></p>
          <p class="fw-bold fs-5 mb-0"><?= e($val) ?></p>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if (!$payments): ?>
    <div class="alert alert-light border">No payments found. Import seed data or complete a booking payment.</div>
  <?php else: ?>
  <div class="table-wrapper">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
      <h5 class="fw-semibold mb-0">
        Recent Transactions
        <?php if ($activeFilter !== 'all'): ?>
          <span class="badge bg-primary ms-2" style="font-size:.75rem;"><?= ucfirst($activeFilter) ?></span>
        <?php endif; ?>
      </h5>
      <div class="d-flex align-items-center gap-3">
        <?php if ($activeFilter !== 'all'): ?>
        <a href="<?= htmlspecialchars(admin_page_url('payments'), ENT_QUOTES, 'UTF-8') ?>" class="small text-muted text-decoration-none d-flex align-items-center gap-1">
          <span class="material-symbols-outlined" style="font-size:15px;">close</span> Clear filter
        </a>
        <?php endif; ?>
        <div class="input-group input-group-sm" style="max-width:220px;">
          <span class="input-group-text bg-white border-end-0">
            <span class="material-symbols-outlined" style="font-size:15px;">search</span>
          </span>
          <input id="searchInput" type="text" class="form-control border-start-0 ps-0"
                 placeholder="Search transactions…" oninput="applyFilters()">
        </div>
      </div>
    </div>

    <?php if (!$filteredPayments): ?>
      <div class="p-4 text-center text-muted py-5">
        <span class="material-symbols-outlined d-block mb-2" style="font-size:40px;color:#ccc;">receipt_long</span>
        No <?= $activeFilter !== 'all' ? ucfirst($activeFilter).' ' : '' ?>transactions found.
      </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="paymentsTable">
        <thead class="table-light">
          <tr>
            <th class="ps-4 section-label py-3">Transaction ID</th>
            <th class="section-label">Property / Payer</th>
            <th class="section-label">Method</th>
            <th class="section-label">Date</th>
            <th class="section-label">Amount</th>
            <th class="section-label">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filteredPayments as $pay): ?>
          <?php
            $txnId  = 'TXN-' . str_pad((string)$pay['payment_id'], 5, '0', STR_PAD_LEFT);
            $search = strtolower($txnId . ' ' . $pay['property_title'] . ' ' . $pay['payer_name'] . ' ' . $pay['method'] . ' ' . $pay['status']);
          ?>
          <tr data-search="<?= e($search) ?>">
            <td class="ps-4 fw-semibold small font-monospace"><?= e($txnId) ?></td>
            <td>
              <div class="small fw-semibold"><?= e($pay['property_title']) ?></div>
              <div class="text-muted" style="font-size:.75rem;">Paid by <?= e($pay['payer_name']) ?></div>
            </td>
            <td class="text-muted small"><?= e(ucfirst($pay['method'] ?? '—')) ?></td>
            <td class="text-muted small"><?= shortDate($pay['paid_at']) ?></td>
            <td class="fw-semibold small"><?= money($pay['amount']) ?></td>
            <td>
              <span class="badge <?= payStatusClass($pay['status']) ?> rounded-pill">
                <?= e(ucfirst($pay['status'])) ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
          <tr id="pay-empty-row" style="display:none;">
            <td colspan="6" class="text-center py-5 text-muted">
              <span class="material-symbols-outlined d-block mb-2" style="font-size:40px;color:#ccc;">search_off</span>
              No results for &ldquo;<strong id="pay-empty-term"></strong>&rdquo;
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>
