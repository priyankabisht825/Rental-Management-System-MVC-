<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) return;

$q          = $pageData['query']   ?? '';
$results    = $pageData['results'] ?? [];
$properties = $results['properties'] ?? [];
$bookings   = $results['bookings']   ?? [];
$users      = $results['users']      ?? [];
$payments   = $results['payments']   ?? [];
$total      = count($properties)+count($bookings)+count($users)+count($payments);
?>

<div id="global-search-results" class="p-4" data-query="<?= e($q) ?>">

  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <?php if ($q): ?>
        <h2 class="fw-bold mb-1">Results for <span class="text-primary">"<?= e($q) ?>"</span></h2>
        <p class="text-muted mb-0"><?= $total ?> result<?= $total!==1?'s':'' ?> found</p>
      <?php else: ?>
        <h2 class="fw-bold mb-1">Global Search</h2>
        <p class="text-muted mb-0">Type in the search bar and press <kbd>Enter</kbd> to find anything.</p>
      <?php endif; ?>
    </div>
    <?php if ($q): ?>
    <a href="<?= htmlspecialchars(admin_page_url('search'), ENT_QUOTES, 'UTF-8') ?>" class="text-muted small d-flex align-items-center gap-1 text-decoration-none">
      <span class="material-symbols-outlined" style="font-size:16px;">close</span> Clear search
    </a>
    <?php endif; ?>
  </div>

  <?php if (!$q): ?>
  <div class="text-center py-5 text-muted">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:72px;">travel_explore</span>
    <p class="fw-semibold fs-5">Search across properties, bookings, users &amp; payments</p>
  </div>

  <?php elseif ($total===0): ?>
  <div class="text-center py-5 text-muted">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:72px;">search_off</span>
    <p class="fw-semibold fs-5">No results for "<?= e($q) ?>"</p>
  </div>

  <?php else: ?>

  <!-- Quick chips -->
  <div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ([
      ['sec-properties','domain','Properties',count($properties)],
      ['sec-bookings','calendar_month','Bookings',count($bookings)],
      ['sec-users','group','Users',count($users)],
      ['sec-payments','payments','Payments',count($payments)],
    ] as [$id,$icon,$lbl,$cnt]):
      if (!$cnt) continue;
    ?>
    <a href="#<?= $id ?>" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
      <span class="material-symbols-outlined" style="font-size:16px;"><?= $icon ?></span>
      <?= $lbl ?>
      <span class="badge bg-primary ms-1 search-count-badge"><?= $cnt ?></span>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Properties -->
  <?php if ($properties): ?>
  <section id="sec-properties" class="search-section mb-5">
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="material-symbols-outlined text-primary">domain</span>
      <h5 class="fw-bold mb-0">Properties</h5>
      <span class="badge bg-primary search-count-badge"><?= count($properties) ?></span>
    </div>
    <div class="row g-3">
      <?php foreach ($properties as $p):
        $city   = trim(($p['city']??'').', '.($p['state']??''), ', ');
        $rating = number_format((float)($p['rating']??0),1);
        $active = $p['is_active'] ? 'Active' : 'Inactive';
      ?>
      <div class="col-12 col-md-6 col-lg-4">
        <a href="<?= htmlspecialchars(admin_page_url('properties'), ENT_QUOTES, 'UTF-8') ?>"
           class="search-result-card d-block text-decoration-none stat-card p-0 overflow-hidden"
           data-search="<?= e(strtolower($p['title'].' '.$city.' '.$active)) ?>">
          <div style="height:130px;background:#f0f0f0;overflow:hidden;">
            <?php if (!empty($p['image_url'])): ?>
            <img src="<?= e(safe_media_url($p['image_url'], default_property_image_url())) ?>" alt="<?= e($p['title']) ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
              <span class="material-symbols-outlined" style="font-size:48px;">image</span>
            </div>
            <?php endif; ?>
          </div>
          <div class="p-3">
            <p class="fw-semibold small mb-0 text-dark"><?= e($p['title']) ?></p>
            <p class="text-muted mb-2" style="font-size:.75rem;"><?= e($city?:'No location') ?></p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-primary small"><?= money($p['price_per_night']) ?><span class="text-muted fw-normal">/night</span></span>
              <span class="text-warning small d-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:12px;">star</span><?= $rating ?>
              </span>
            </div>
            <span class="badge <?= $p['is_active']?'badge-published':'badge-inactive' ?> mt-2"><?= $active ?></span>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="search-section-empty text-center text-muted py-3 d-none">No matching properties</p>
  </section>
  <?php endif; ?>

  <!-- Bookings -->
  <?php if ($bookings): ?>
  <section id="sec-bookings" class="search-section mb-5">
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="material-symbols-outlined text-primary">calendar_month</span>
      <h5 class="fw-bold mb-0">Bookings</h5>
      <span class="badge bg-primary search-count-badge"><?= count($bookings) ?></span>
    </div>
    <div class="table-wrapper">
      <?php foreach ($bookings as $b):
        $sc = ['confirmed'=>'badge-confirmed','pending'=>'badge-pending','cancelled'=>'badge-cancelled','completed'=>'badge-completed'][$b['status']??''] ?? '';
      ?>
      <a href="<?= htmlspecialchars(admin_page_url('bookings'), ENT_QUOTES, 'UTF-8') ?>"
         class="search-result-card d-flex align-items-center gap-3 px-4 py-3 border-bottom text-decoration-none text-dark hover-bg"
         data-search="<?= e(strtolower('#'.$b['booking_id'].' '.$b['guest_name'].' '.$b['property_title'].' '.$b['status'])) ?>">
        <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="width:38px;height:38px;flex-shrink:0;">
          <span class="material-symbols-outlined text-primary" style="font-size:18px;">calendar_month</span>
        </div>
        <div class="flex-grow-1 min-width-0">
          <p class="fw-semibold small mb-0"><?= e($b['property_title']) ?></p>
          <p class="text-muted mb-0" style="font-size:.75rem;"><?= e($b['guest_name']) ?> · <?= shortDate($b['check_in']) ?> → <?= shortDate($b['check_out']) ?></p>
        </div>
        <div class="text-end flex-shrink-0">
          <p class="fw-semibold small mb-1"><?= money($b['total_amount']) ?></p>
          <span class="badge <?= $sc ?>"><?= ucfirst($b['status']) ?></span>
        </div>
        <span class="text-muted small font-monospace flex-shrink-0">#<?= e($b['booking_id']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="search-section-empty text-center text-muted py-3 d-none">No matching bookings</p>
  </section>
  <?php endif; ?>

  <!-- Users -->
  <?php if ($users): ?>
  <section id="sec-users" class="search-section mb-5">
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="material-symbols-outlined text-primary">group</span>
      <h5 class="fw-bold mb-0">Users</h5>
      <span class="badge bg-primary search-count-badge"><?= count($users) ?></span>
    </div>
    <div class="row g-3">
      <?php foreach ($users as $u):
        $roles   = $u['roles']??'user';
        $blocked = (int)($u['is_blocked']??0);
        $avatar  = safe_avatar_url('', (string)($u['name'] ?? 'User'), '#2c4de1');
      ?>
      <div class="col-12 col-md-6">
        <a href="<?= htmlspecialchars(admin_page_url('users'), ENT_QUOTES, 'UTF-8') ?>"
           class="search-result-card d-flex align-items-center gap-3 stat-card text-decoration-none text-dark hover-bg"
           data-search="<?= e(strtolower($u['name'].' '.$u['email'].' '.($u['phone']??'').' '.$roles)) ?>">
          <img src="<?= $avatar ?>" alt="<?= e($u['name']) ?>" class="rounded-circle border" style="width:42px;height:42px;flex-shrink:0;">
          <div class="flex-grow-1 min-width-0">
            <p class="fw-semibold small mb-0"><?= e($u['name']) ?></p>
            <p class="text-muted mb-1" style="font-size:.75rem;"><?= e($u['email']) ?></p>
            <div class="d-flex gap-1 flex-wrap">
              <?php foreach (explode(', ', $roles) as $role): ?>
              <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem;"><?= e(trim($role)) ?></span>
              <?php endforeach; ?>
              <?php if ($blocked): ?><span class="badge badge-cancelled" style="font-size:.7rem;">Blocked</span><?php endif; ?>
            </div>
          </div>
          <div class="text-end text-muted flex-shrink-0" style="font-size:.75rem;">
            <p class="mb-0"><?= (int)($u['property_count']??0) ?> properties</p>
            <p class="mb-0"><?= (int)($u['booking_count']??0) ?> bookings</p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="search-section-empty text-center text-muted py-3 d-none">No matching users</p>
  </section>
  <?php endif; ?>

  <!-- Payments -->
  <?php if ($payments): ?>
  <section id="sec-payments" class="search-section mb-5">
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="material-symbols-outlined text-primary">payments</span>
      <h5 class="fw-bold mb-0">Payments</h5>
      <span class="badge bg-primary search-count-badge"><?= count($payments) ?></span>
    </div>
    <div class="table-wrapper">
      <?php foreach ($payments as $pay):
        $sc = ['success'=>'badge-confirmed','pending'=>'badge-pending','failed'=>'badge-cancelled'][$pay['status']??''] ?? '';
      ?>
      <a href="<?= htmlspecialchars(admin_page_url('payments'), ENT_QUOTES, 'UTF-8') ?>"
         class="search-result-card d-flex align-items-center gap-3 px-4 py-3 border-bottom text-decoration-none text-dark hover-bg"
         data-search="<?= e(strtolower('#'.$pay['payment_id'].' '.$pay['payer_name'].' '.$pay['property_title'].' '.$pay['status'])) ?>">
        <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="width:38px;height:38px;flex-shrink:0;">
          <span class="material-symbols-outlined text-primary" style="font-size:18px;">payments</span>
        </div>
        <div class="flex-grow-1 min-width-0">
          <p class="fw-semibold small mb-0"><?= e($pay['property_title']) ?></p>
          <p class="text-muted mb-0" style="font-size:.75rem;"><?= e($pay['payer_name']) ?> · <?= e(ucfirst($pay['method']??'')) ?> · <?= $pay['paid_at']?shortDate($pay['paid_at']):'—' ?></p>
        </div>
        <div class="text-end flex-shrink-0">
          <p class="fw-semibold small mb-1"><?= money($pay['amount']) ?></p>
          <span class="badge <?= $sc ?>"><?= ucfirst($pay['status']) ?></span>
        </div>
        <span class="text-muted small font-monospace flex-shrink-0">#<?= e($pay['payment_id']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="search-section-empty text-center text-muted py-3 d-none">No matching payments</p>
  </section>
  <?php endif; ?>

  <?php endif; ?>
</div>
