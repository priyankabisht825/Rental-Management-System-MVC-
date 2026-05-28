<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) { return; }
$hosts      = $pageData['hosts']       ?? [];
$hostDetail = $pageData['host_detail'] ?? null;
$stats      = $pageData['stats']       ?? [];
$message    = $pageData['message']     ?? '';
?>
<div class="p-4">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div>
      <h2 class="fw-bold mb-1">Host Approval</h2>
      <p class="text-muted mb-0">Review, inspect and approve or reject host accounts.</p>
    </div>
  </div>

  <?php if ($message): ?>
  <div class="alert alert-primary d-flex align-items-center gap-2 mb-4">
    <span class="material-symbols-outlined">info</span> <?= e($message) ?>
  </div>
  <?php endif; ?>

  <?php if (!$hostDetail): ?>
  <!-- Stat cards (clickable filters) -->
  <?php
  $filterCards = [
    ['Total Hosts', $stats['hosts']??0,         'all'],
    ['Pending',     $stats['pending_hosts']??0,  'pending'],
    ['Approved',    $stats['approved_hosts']??0, 'approved'],
    ['Rejected',    $stats['rejected_hosts']??0, 'rejected'],
  ];
  $activeFilter = $_GET['filter'] ?? 'all';
  // Filter hosts list based on active filter
  $filteredHosts = ($activeFilter === 'all')
    ? $hosts
    : array_values(array_filter($hosts, fn($h) => ($h['host_status'] ?? '') === $activeFilter));
  ?>
  <div class="row g-3 mb-4">
    <?php foreach ($filterCards as [$lbl,$val,$fkey]): ?>
    <div class="col-6 col-md-3">
      <a href="<?= htmlspecialchars(admin_page_url('users', ['filter' => $fkey]), ENT_QUOTES, 'UTF-8') ?>"
         class="stat-card d-block text-decoration-none <?= $activeFilter===$fkey ? 'border-primary border-2' : '' ?>"
         style="cursor:pointer;">
        <p class="section-label mb-1"><?= e($lbl) ?></p>
        <p class="fw-bold fs-4 mb-0 <?= $activeFilter===$fkey ? 'text-primary' : '' ?>"><?= e($val) ?></p>
      </a>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="table-wrapper">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
      <h5 class="fw-semibold mb-0">
        Host Users
        <?php if ($activeFilter !== 'all'): ?>
          <span class="badge bg-primary ms-2" style="font-size:.75rem;"><?= ucfirst($activeFilter) ?></span>
        <?php endif; ?>
      </h5>
      <?php if ($activeFilter !== 'all'): ?>
      <a href="<?= htmlspecialchars(admin_page_url('users'), ENT_QUOTES, 'UTF-8') ?>" class="small text-muted text-decoration-none d-flex align-items-center gap-1">
        <span class="material-symbols-outlined" style="font-size:15px;">close</span> Clear filter
      </a>
      <?php endif; ?>
    </div>
    <?php if (!$filteredHosts): ?>
      <div class="p-4"><div class="alert alert-light border mb-0">No <?= $activeFilter !== 'all' ? ucfirst($activeFilter).' ' : '' ?>host users found.</div></div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="ps-4 section-label py-3">Host</th>
            <th class="section-label">Phone</th>
            <th class="section-label">Properties</th>
            <th class="section-label">Rating</th>
            <th class="section-label">Status</th>
            <th class="section-label text-end pe-4">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filteredHosts as $host): ?>
          <tr>
            <td class="ps-4">
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white bg-primary" style="width:38px;height:38px;font-size:.8rem;">
                  <?= e(initials($host['name'])) ?>
                </div>
                <div>
                  <div class="fw-semibold small"><?= e($host['name']) ?></div>
                  <div class="text-muted" style="font-size:.75rem;"><?= e($host['email']) ?></div>
                </div>
              </div>
            </td>
            <td class="text-muted small"><?= e($host['phone'] ?: '-') ?></td>
            <td><?= e($host['property_count']) ?></td>
            <td><?= number_format((float)$host['rating'],2) ?></td>
            <td><span class="badge <?= statusClass($host['host_status']) ?> rounded-pill"><?= e(ucfirst($host['host_status'])) ?></span></td>
            <td class="pe-4 text-end">
              <a href="<?= htmlspecialchars(admin_page_url('users', ['host_id' => (string) $host['user_id'], 'filter' => $activeFilter]), ENT_QUOTES, 'UTF-8') ?>"
                 class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:16px;">visibility</span> View
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <?php else:
    $status = (string)$hostDetail['host_status'];
    $backFilter = $_GET['filter'] ?? 'all';
    $avatar = safe_avatar_url($hostDetail['avatar_url'] ?? '', (string)($hostDetail['name'] ?? 'Host'), '#2c4de1');
    $idProofImage = trim((string)($hostDetail['id_proof_image'] ?? ''));
    $fullAddress = trim(implode(', ', array_filter([
      $hostDetail['address_line'] ?? '',
      $hostDetail['city'] ?? '',
      $hostDetail['state'] ?? '',
      $hostDetail['country'] ?? '',
      $hostDetail['pincode'] ?? '',
    ])));
  ?>
  <!-- Detail view -->
  <div class="mb-3">
    <a href="<?= htmlspecialchars(admin_page_url('users', ['filter' => $backFilter]), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span> Back to Host List
    </a>
  </div>

  <div class="table-wrapper mb-4">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
      <div class="d-flex align-items-center gap-3">
        <?php if ($avatar !== ''): ?>
          <img src="<?= e($avatar) ?>" alt="<?= e($hostDetail['name']) ?>" class="rounded-circle border" style="width:56px;height:56px;object-fit:cover;">
        <?php else: ?>
          <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white bg-primary" style="width:56px;height:56px;font-size:1.2rem;">
            <?= e(initials($hostDetail['name'])) ?>
          </div>
        <?php endif; ?>
        <div>
          <h5 class="fw-bold mb-0"><?= e($hostDetail['name']) ?></h5>
          <p class="text-muted small mb-0"><?= e($hostDetail['email']) ?> | <?= e($hostDetail['phone']?:'No phone') ?></p>
          <small class="text-muted">Joined <?= shortDate($hostDetail['created_at']) ?></small>
        </div>
      </div>
      <span class="badge <?= statusClass($status) ?> rounded-pill"><?= e(ucfirst($status)) ?></span>
    </div>

    <div class="row g-0 border-bottom">
      <?php foreach ([['Properties',$hostDetail['property_count']],['Avg Rating',number_format((float)$hostDetail['rating'],2)],['Booking Value',money($hostDetail['booking_value'])],['Account',(int)$hostDetail['is_blocked']===1?'Blocked':'Active']] as [$lbl,$val]): ?>
      <div class="col-6 col-md-3 p-4 border-end">
        <p class="section-label mb-1"><?= e($lbl) ?></p>
        <p class="fw-bold fs-5 mb-0"><?= $val ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="p-4">
      <h6 class="fw-semibold mb-3">User Details</h6>
      <div class="row g-3 mb-4">
        <?php foreach ([
          ['Gender', $hostDetail['gender'] ? ucfirst((string)$hostDetail['gender']) : 'Not added'],
          ['Date of Birth', $hostDetail['date_of_birth'] ? shortDate((string)$hostDetail['date_of_birth']) : 'Not added'],
          ['ID Proof Type', $hostDetail['id_proof_type'] ? ucwords(str_replace('_', ' ', (string)$hostDetail['id_proof_type'])) : 'Not added'],
          ['ID Proof Number', $hostDetail['id_proof_number'] ?: 'Not added'],
          ['Address', $fullAddress !== '' ? $fullAddress : 'Not added'],
          ['Account Status', (int)$hostDetail['is_blocked'] === 1 ? 'Blocked' : 'Active'],
        ] as [$label, $value]): ?>
        <div class="col-md-6">
          <div class="border rounded-4 p-3 h-100 bg-light-subtle">
            <div class="section-label mb-1"><?= e($label) ?></div>
            <div class="fw-semibold"><?= e((string)$value) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php if ($idProofImage !== ''): ?>
      <div class="mb-4">
        <h6 class="fw-semibold mb-3">ID Proof Image</h6>
        <img
          src="<?= e(rtrim(URLROOT, '/') . '/' . ltrim($idProofImage, '/')) ?>"
          alt="ID Proof"
          class="border rounded-4 shadow-sm"
          style="width:100%;max-width:260px;height:180px;object-fit:cover;"
        >
      </div>
      <?php endif; ?>

      <h6 class="fw-semibold mb-3">Host Properties</h6>
      <?php if (empty($hostDetail['properties'])): ?>
        <div class="alert alert-light border">No properties yet.</div>
      <?php else: ?>
      <div class="table-responsive border rounded">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-light">
            <tr>
              <th class="ps-3 section-label py-2">Property</th>
              <th class="section-label">Location</th>
              <th class="section-label">Price/Night</th>
              <th class="section-label">Bookings</th>
              <th class="section-label">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hostDetail['properties'] as $prop): ?>
            <tr>
              <td class="ps-3"><?= e($prop['title']) ?></td>
              <td class="text-muted"><?= e(trim(($prop['city']??'').', '.($prop['state']??''), ', ')) ?></td>
              <td><?= money($prop['price_per_night']) ?></td>
              <td><?= e($prop['booking_count']) ?></td>
              <td><?= (int)$prop['is_active']===1 ? 'Active' : 'Inactive' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <div class="d-flex justify-content-end gap-2 px-4 py-3 border-top bg-light">
      <form method="post" action="<?= htmlspecialchars(admin_page_url('users'), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="host_id" value="<?= e($hostDetail['user_id']) ?>">
        <input type="hidden" name="host_action" value="reject">
        <button type="submit" class="btn btn-outline-danger">Reject &amp; Mail</button>
      </form>
      <form method="post" action="<?= htmlspecialchars(admin_page_url('users'), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="host_id" value="<?= e($hostDetail['user_id']) ?>">
        <input type="hidden" name="host_action" value="delete">
        <button type="submit" class="btn btn-outline-secondary">Delete Host Role</button>
      </form>
      <form method="post" action="<?= htmlspecialchars(admin_page_url('users'), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="host_id" value="<?= e($hostDetail['user_id']) ?>">
        <input type="hidden" name="host_action" value="approve">
        <button type="submit" class="btn btn-primary">Approve &amp; Mail</button>
      </form>
    </div>
  </div>
  <?php endif; ?>
</div>
