<?php
$navbarNotifications = [];
$pendingHosts  = (int) ($pageData['stats']['pending_hosts'] ?? 0);
$pendingOrders = (int) ($pageData['stats']['active_bookings'] ?? 0);

$renderNavIcon = static function (string $icon, string $class = '', int $size = 18): string {
    $svgClass = trim('admin-nav-icon ' . $class);
    $style = 'width:' . $size . 'px;height:' . $size . 'px;';

    return match ($icon) {
        'search' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>',
        'notifications' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path><path d="M9 17a3 3 0 0 0 6 0"></path></svg>',
        'notifications_off' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><path d="M10.6 5.2A6 6 0 0 1 18 11v3.2a2 2 0 0 0 .6 1.4L20 17H8"></path><path d="M4 4l16 16"></path><path d="M9 17a3 3 0 0 0 5.3 1.8"></path><path d="M6 8.7A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17"></path></svg>',
        'help' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><circle cx="12" cy="12" r="9"></circle><path d="M9.1 9a3 3 0 1 1 5.8 1c0 2-3 2-3 4"></path><path d="M12 17h.01"></path></svg>',
        'settings' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.7 1.7 0 0 0-1.5 1z"></path></svg>',
        'person_alert' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="4"></circle><path d="M18 8v4"></path><path d="M18 15h.01"></path></svg>',
        'calendar_clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="' . $svgClass . '" style="' . $style . '"><rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path><path d="M12 14v3l2 1"></path></svg>',
        default => '<span class="' . $svgClass . '" style="' . $style . 'display:inline-flex;align-items:center;justify-content:center;">•</span>',
    };
};

if ($pendingHosts > 0) {
    $navbarNotifications[] = [
        'icon' => 'person_alert',
        'text' => $pendingHosts . ' host approval' . ($pendingHosts !== 1 ? 's' : '') . ' waiting',
        'href' => admin_page_url('users'),
        'warn' => true,
    ];
}
if ($pendingOrders > 0) {
    $navbarNotifications[] = [
        'icon' => 'calendar_clock',
        'text' => $pendingOrders . ' active booking' . ($pendingOrders !== 1 ? 's' : '') . ' to review',
        'href' => admin_page_url('bookings'),
        'warn' => false,
    ];
}
$totalNotifications = count($navbarNotifications);

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$sessionAvatarRaw = $_SESSION['admin_avatar'] ?? '';
$avatarSrc = safe_avatar_url($sessionAvatarRaw, $adminName, '#2c4de1');
?>

<header class="admin-navbar sticky-top d-flex align-items-center px-4 border-bottom" style="height:64px;z-index:1040;">
  <div class="d-flex align-items-center justify-content-between w-100">

    <div class="d-flex align-items-center gap-3 flex-grow-1">
      <span class="fw-bold fs-5 d-none d-lg-inline text-dark">
        <?= htmlspecialchars($pageMeta['label'] ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?>
      </span>

      <div class="input-group" style="max-width:380px;">
        <span class="input-group-text bg-white border-end-0">
          <span style="cursor:pointer;display:inline-flex;" onclick="nbDoSearch()"><?= $renderNavIcon('search') ?></span>
        </span>
        <input
          id="navbar-search-input"
          type="text"
          autocomplete="off"
          placeholder="<?= htmlspecialchars($pageMeta['search'] ?? 'Search...') ?>"
          class="form-control border-start-0 ps-0"
          oninput="nbSearch(this.value)"
          onkeydown="if(event.key==='Enter'){nbDoSearch();}">
        <button id="nb-search-clear" type="button" class="btn btn-outline-secondary border-start-0 d-none"
                onclick="nbClearSearch()" style="border-left:none;">
          <span class="material-symbols-outlined" style="font-size:16px;">close</span>
        </button>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 ms-3">
      <div class="dropdown">
        <button type="button" class="btn btn-light btn-sm position-relative p-2"
                data-bs-toggle="dropdown" aria-label="Notifications">
          <?= $renderNavIcon('notifications') ?>
          <?php if ($totalNotifications > 0): ?>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">
            <?= $totalNotifications ?>
          </span>
          <?php endif; ?>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow" style="width:320px;border-radius:12px;">
          <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <span class="fw-semibold small">Notifications</span>
            <?php if ($totalNotifications > 0): ?>
            <span class="badge bg-danger-subtle text-danger"><?= $totalNotifications ?> new</span>
            <?php endif; ?>
          </div>

          <?php if (empty($navbarNotifications)): ?>
          <div class="text-center py-4 text-muted">
            <span class="d-block mb-1"><?= $renderNavIcon('notifications_off', '', 36) ?></span>
            <small>All caught up!</small>
          </div>
          <?php else: ?>
          <ul class="list-unstyled mb-0" style="max-height:220px;overflow-y:auto;">
            <?php foreach ($navbarNotifications as $n): ?>
            <li>
              <a href="<?= htmlspecialchars($n['href'], ENT_QUOTES, 'UTF-8') ?>" class="dropdown-item d-flex align-items-start gap-2 py-2">
                <span class="mt-1 d-inline-flex <?= $n['warn'] ? 'text-warning' : 'text-primary' ?>"><?= $renderNavIcon($n['icon']) ?></span>
                <span class="small"><?= htmlspecialchars($n['text']) ?></span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
          <div class="border-top px-3 py-2">
            <a href="<?= htmlspecialchars(admin_page_url('dashboard'), ENT_QUOTES, 'UTF-8') ?>" class="small text-primary">View dashboard -></a>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <button type="button" class="btn btn-light btn-sm p-2" onclick="nbOpenHelp()" aria-label="Help">
        <?= $renderNavIcon('help') ?>
      </button>

      <div class="vr mx-1 d-none d-md-block"></div>

      <a href="<?= htmlspecialchars(admin_page_url('settings'), ENT_QUOTES, 'UTF-8') ?>" class="d-flex align-items-center gap-1 text-decoration-none rounded p-1 hover-bg"
         title="Go to Settings">
        <img src="<?= $avatarSrc ?>" alt="<?= htmlspecialchars($adminName) ?>"
             class="rounded-circle border" style="width:36px;height:36px;object-fit:cover;">
        <span class="text-muted d-none d-md-inline-flex"><?= $renderNavIcon('settings', '', 16) ?></span>
      </a>

    </div>
  </div>
</header>

<div class="modal fade" id="helpModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold">Help &amp; Shortcuts</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="max-height:380px;overflow-y:auto;">
        <p class="text-muted text-uppercase small fw-semibold mb-3" style="letter-spacing:.08em;">Keyboard Shortcuts</p>
        <?php foreach ([
          ['/', 'Focus search bar'],
          ['Esc', 'Clear search'],
          ['?', 'Open this panel'],
          ['G + D', 'Go to Dashboard'],
          ['G + P', 'Go to Properties'],
          ['G + B', 'Go to Bookings'],
          ['G + U', 'Go to Users'],
        ] as [$k, $d]): ?>
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <span class="small"><?= htmlspecialchars($d) ?></span>
          <kbd><?= htmlspecialchars($k) ?></kbd>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
