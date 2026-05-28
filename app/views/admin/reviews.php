<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) return;
$reviews = $pageData['reviews'] ?? [];
$stats   = $pageData['stats']   ?? [];
$msg     = $_GET['msg'] ?? '';
?>
<div class="p-4">

  <?php if ($msg): ?>
  <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
    <span class="material-symbols-outlined">check_circle</span> <?= e($msg) ?>
  </div>
  <?php endif; ?>

  <!-- Stat cards -->
  <div class="row g-3 mb-4 mx-0">
    <?php foreach ([
      ['Platform Rating', number_format((float)($stats['rating']??0),2), 'star',           'text-primary',   'published'],
      ['Total Reviews',   $stats['total']??0,                            'reviews',         'text-secondary', 'all'],
      ['Needs Attention', $stats['attention']??0,                        'pending_actions', 'text-danger',    'attention'],
      ['Five Star',       $stats['five_star']??0,                        'trending_up',     'text-primary',   'five'],
    ] as [$label,$val,$icon,$cls,$filter]): ?>
    <div class="col-6 col-md-3">
      <div class="stat-card d-flex align-items-center gap-3 stat-card-clickable"
           onclick="filterByCard('<?= $filter ?>')" title="Click to filter">
        <div class="rounded-circle d-flex align-items-center justify-content-center <?= $cls ?>" style="width:44px;height:44px;background:rgba(0,0,0,.04);">
          <span class="material-symbols-outlined"><?= $icon ?></span>
        </div>
        <div>
          <p class="section-label mb-0"><?= e($label) ?></p>
          <p class="fw-bold fs-5 mb-0"><?= e($val) ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="d-flex align-items-end justify-content-between mb-3 flex-wrap gap-2">
    <div>
      <h2 class="fw-bold mb-1">Review Moderation</h2>
      <p class="text-muted mb-0">Reply, hide, or delete guest reviews.</p>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="text-muted small" id="reviews-count"><?= count($reviews) ?> review<?= count($reviews)!==1?'s':'' ?></span>
      <div class="input-group input-group-sm" style="max-width:230px;">
        <span class="input-group-text bg-white border-end-0">
          <span class="material-symbols-outlined" style="font-size:15px;">search</span>
        </span>
        <input id="searchInput" type="text" class="form-control border-start-0 ps-0"
               placeholder="Search reviews…" oninput="applyFilters()">
        <button type="button" class="btn btn-outline-secondary border-start-0 d-none" id="rv-clear-btn"
                onclick="clearReviewSearch()" style="border-left:none;">
          <span class="material-symbols-outlined" style="font-size:15px;">close</span>
        </button>
      </div>
    </div>
  </div>

  <?php if (!$reviews): ?>
    <div class="alert alert-light border">No reviews yet.</div>
  <?php else: ?>
  <div class="row g-3 mx-0" id="reviews-grid">
    <?php foreach ($reviews as $r):
      $reviewId   = (int)($r['review_id']??0);
      $rating     = (int)($r['rating']??0);
      $isHidden   = (bool)((int)($r['is_hidden']??0));
      $adminReply = (string)($r['admin_reply']??'');
      $hasReply   = trim($adminReply) !== '';
      $isLow      = $rating<=3;
      $searchStr  = strtolower(
        ($r['property_title']??'') . ' ' .
        ($r['reviewer_name']??'') . ' ' .
        ($r['review_text']??'') . ' ' .
        ($r['city']??'') . ' ' .
        ($r['state']??'') . ' ' .
        ($isHidden ? 'hidden' : ($isLow ? 'attention' : 'published')) . ($rating===5 ? ' five' : '')
      );
    ?>
    <div class="col-12 col-lg-6 rv-card" data-search="<?= e($searchStr) ?>">
      <div class="stat-card d-flex flex-column <?= $isHidden ? 'opacity-50' : '' ?>">
        <!-- Header -->
        <div class="d-flex align-items-start gap-3 pb-3 border-bottom mb-3">
          <div class="rounded overflow-hidden flex-shrink-0 border" style="width:72px;height:72px;background:#f0f0f0;">
            <?php if (!empty($r['image_url'])): ?>
              <img src="<?= e(safe_media_url($r['image_url'], default_property_image_url())) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
              <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                <span class="material-symbols-outlined">home</span>
              </div>
            <?php endif; ?>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex gap-1 mb-1">
              <?php if ($isHidden): ?>
                <span class="badge badge-inactive">Hidden</span>
              <?php elseif ($isLow): ?>
                <span class="badge badge-cancelled">Attention</span>
              <?php else: ?>
                <span class="badge badge-confirmed">Published</span>
              <?php endif; ?>
              <?php if ($hasReply): ?><span class="badge bg-primary-subtle text-primary">Replied</span><?php endif; ?>
            </div>
            <h6 class="fw-semibold mb-0"><?= e($r['property_title']??'') ?></h6>
            <small class="text-muted"><?= e(trim(($r['city']??'').', '.($r['state']??''), ', ')) ?></small>
          </div>
          <div class="text-end flex-shrink-0">
            <div class="text-warning"><?php for($i=1;$i<=5;$i++) echo '<span class="material-symbols-outlined" style="font-size:14px;'.($i<=$rating?"font-variation-settings:'FILL' 1":'').'">star</span>'; ?></div>
            <small class="text-muted"><?= shortDate($r['created_at']??null) ?></small>
          </div>
        </div>
        <!-- Reviewer -->
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold bg-secondary text-white" style="width:34px;height:34px;font-size:.75rem;">
            <?= e(initials($r['reviewer_name']??'')) ?>
          </div>
          <div>
            <div class="small fw-semibold"><?= e($r['reviewer_name']??'') ?></div>
            <div class="text-muted" style="font-size:.75rem;">Verified Guest · <?= (int)($r['nights']??0) ?> nights</div>
          </div>
        </div>
        <p class="text-muted fst-italic mb-2">&ldquo;<?= e($r['review_text']??'') ?>&rdquo;</p>
        <?php if ($hasReply): ?>
        <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded p-2 mb-2">
          <small class="text-primary fw-semibold d-flex align-items-center gap-1 mb-1">
            <span class="material-symbols-outlined" style="font-size:14px;">admin_panel_settings</span> Admin Reply
          </small>
          <small><?= e($adminReply) ?></small>
        </div>
        <?php endif; ?>
        <!-- Actions -->
        <div class="d-flex gap-2 flex-wrap mt-auto pt-3 border-top">
          <button type="button" onclick="rsToggleReply(<?= $reviewId ?>)"
            class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
            <span class="material-symbols-outlined" style="font-size:15px;">reply</span>
            <?= $hasReply ? 'Edit Reply' : 'Reply' ?>
          </button>
          <form method="POST" action="<?= htmlspecialchars(admin_page_url('reviews'), ENT_QUOTES, 'UTF-8') ?>" class="d-inline">
            <input type="hidden" name="review_action" value="toggle_hidden">
            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
            <button type="submit" class="btn btn-sm <?= $isHidden ? 'btn-outline-primary' : 'btn-outline-secondary' ?> d-flex align-items-center gap-1">
              <span class="material-symbols-outlined" style="font-size:15px;"><?= $isHidden ? 'visibility' : 'visibility_off' ?></span>
              <?= $isHidden ? 'Unhide' : 'Hide' ?>
            </button>
          </form>
          <form method="POST" action="<?= htmlspecialchars(admin_page_url('reviews'), ENT_QUOTES, 'UTF-8') ?>" class="ms-auto d-inline"
                onsubmit="return confirm('Delete this review permanently?')">
            <input type="hidden" name="review_action" value="delete">
            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
              <span class="material-symbols-outlined" style="font-size:15px;">delete</span> Delete
            </button>
          </form>
        </div>
        <!-- Reply form -->
        <div id="reply-form-<?= $reviewId ?>" class="d-none mt-3 pt-3 border-top">
          <form method="POST" action="<?= htmlspecialchars(admin_page_url('reviews'), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="review_action" value="reply">
            <input type="hidden" name="review_id" value="<?= $reviewId ?>">
            <label class="form-label small text-muted">Your reply (visible to guests)</label>
            <textarea name="admin_reply" rows="3" class="form-control mb-2"
              placeholder="Write a professional response..."><?= e($adminReply) ?></textarea>
            <div class="d-flex gap-2 justify-content-end">
              <button type="button" onclick="rsToggleReply(<?= $reviewId ?>)" class="btn btn-sm btn-outline-secondary">Cancel</button>
              <button type="submit" class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:15px;">send</span> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Empty state shown by JS -->
    <div class="col-12" id="rv-empty-row" style="display:none;">
      <div class="text-center py-5 text-muted">
        <span class="material-symbols-outlined d-block mb-2" style="font-size:48px;color:#ccc;">search_off</span>
        No results for &ldquo;<strong id="rv-empty-term"></strong>&rdquo;
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
