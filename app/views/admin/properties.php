<?php
require_once __DIR__ . '/../../helpers/func.php';
if (dbError($pageData)) { return; }
$properties = $pageData['properties'] ?? [];
$stats      = $pageData['stats']      ?? [];
$propertyDetail = $pageData['property_detail'] ?? null;
$editMsg    = $_GET['message']        ?? '';
?>

<?php if ($editMsg): ?>
<div class="rs-toast alert <?= str_contains($editMsg,'Error') ? 'alert-danger' : 'alert-success' ?> d-flex align-items-center gap-2 shadow">
  <span class="material-symbols-outlined"><?= str_contains($editMsg,'Error') ? 'error' : 'check_circle' ?></span>
  <?= e($editMsg) ?>
</div>
<?php endif; ?>

<div class="p-4">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div>
      <h2 class="fw-bold mb-1">Property Inventory</h2>
      <p class="text-muted mb-0">Managing <?= e($stats['total'] ?? 0) ?> properties</p>
    </div>
    <div class="stat-card d-flex align-items-center gap-3 px-3 py-2">
      <span class="material-symbols-outlined text-primary">trending_up</span>
      <div>
        <p class="section-label mb-0">Annualized Value</p>
        <p class="fw-bold fs-5 mb-0"><?= money($stats['portfolio_value'] ?? 0) ?></p>
      </div>
    </div>
  </div>

  <?php if ($propertyDetail): ?>
  <?php
    $gallery = $propertyDetail['images'] ?? [];
    $primaryImage = !empty($gallery[0]['image_url'])
      ? safe_media_url($gallery[0]['image_url'], default_property_image_url())
      : default_property_image_url();
    $amenities = $propertyDetail['amenities_list'] ?? [];
  ?>
  <div class="mb-3">
    <a href="<?= htmlspecialchars(admin_page_url('properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
      <span class="material-symbols-outlined" style="font-size:16px;">arrow_back</span> Back to Property List
    </a>
  </div>

  <div class="table-wrapper mb-4">
    <div class="p-4 border-bottom">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <div class="rounded-4 overflow-hidden border bg-light" style="min-height:280px;">
            <?php if ($primaryImage !== ''): ?>
              <img src="<?= e($primaryImage) ?>" alt="<?= e($propertyDetail['title']) ?>" style="width:100%;height:280px;object-fit:cover;">
            <?php else: ?>
              <div class="d-flex align-items-center justify-content-center text-muted" style="height:280px;">No Image Available</div>
            <?php endif; ?>
          </div>
          <?php if (count($gallery) > 1): ?>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <?php foreach ($gallery as $image): ?>
            <img src="<?= e(safe_media_url($image['image_url'], default_property_image_url())) ?>" alt="Property image" class="rounded-3 border" style="width:78px;height:58px;object-fit:cover;">
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div class="col-lg-7">
          <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div>
              <h3 class="fw-bold mb-1"><?= e($propertyDetail['title']) ?></h3>
              <div class="text-muted d-flex align-items-center gap-1 small">
                <span class="material-symbols-outlined" style="font-size:16px;">location_on</span>
                <?= e(trim(implode(', ', array_filter([$propertyDetail['city'] ?? '', $propertyDetail['state'] ?? '', $propertyDetail['country'] ?? ''])))) ?>
              </div>
            </div>
            <span class="badge <?= (int)$propertyDetail['is_active']===1 ? 'badge-published' : 'badge-inactive' ?> rounded-pill">
              <?= (int)$propertyDetail['is_active']===1 ? 'Published' : 'Inactive' ?>
            </span>
          </div>

          <div class="row g-3 mb-3">
            <?php foreach ([
              ['Nightly Price', money($propertyDetail['price_per_night'] ?? 0)],
              ['Rating', number_format((float)($propertyDetail['rating'] ?? 0), 2) . ' (' . (int)($propertyDetail['review_count'] ?? 0) . ')'],
              ['Bookings', (string) (int)($propertyDetail['booking_count'] ?? 0)],
              ['Revenue', money($propertyDetail['revenue'] ?? 0)],
              ['Type', (string)($propertyDetail['property_type'] ?? 'Property')],
              ['Listing Status', (string)($propertyDetail['listing_status'] ?? 'For Rent')],
              ['Beds / Baths', (int)($propertyDetail['beds'] ?? 0) . ' / ' . (int)($propertyDetail['baths'] ?? 0)],
              ['Area', number_format((int)($propertyDetail['area_sqft'] ?? 0)) . ' sqft'],
            ] as [$label, $value]): ?>
            <div class="col-sm-6">
              <div class="border rounded-4 p-3 h-100 bg-light-subtle">
                <div class="section-label mb-1"><?= e($label) ?></div>
                <div class="fw-semibold"><?= e($value) ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="border rounded-4 p-3 bg-light-subtle mb-3">
            <div class="section-label mb-1">Hosted By</div>
            <div class="fw-semibold"><?= e($propertyDetail['host_name'] ?? 'Unknown Host') ?></div>
            <div class="text-muted small"><?= e($propertyDetail['host_email'] ?? '') ?><?= !empty($propertyDetail['host_phone']) ? ' | ' . e($propertyDetail['host_phone']) : '' ?></div>
          </div>

          <div class="border rounded-4 p-3 bg-light-subtle">
            <div class="section-label mb-1">Description</div>
            <div class="text-muted"><?= nl2br(e($propertyDetail['description'] ?? 'No description added.')) ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="p-4 border-bottom">
      <h5 class="fw-semibold mb-3">Amenities</h5>
      <?php if (!$amenities): ?>
        <div class="alert alert-light border mb-0">No amenities listed.</div>
      <?php else: ?>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($amenities as $amenity): ?>
            <span class="badge text-bg-light border rounded-pill px-3 py-2"><?= e((string)$amenity) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="p-4">
      <h5 class="fw-semibold mb-3">Recent Reviews</h5>
      <?php if (empty($propertyDetail['reviews'])): ?>
        <div class="alert alert-light border mb-0">No reviews yet.</div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($propertyDetail['reviews'] as $review): ?>
          <div class="col-12">
            <div class="border rounded-4 p-3">
              <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <div class="fw-semibold"><?= e($review['reviewer_name'] ?? 'Guest') ?></div>
                <div class="small text-warning">★ <?= number_format((float)($review['rating'] ?? 0), 1) ?></div>
              </div>
              <div class="text-muted small mb-2"><?= e(shortDate($review['created_at'] ?? '')) ?></div>
              <div><?= e($review['review_text'] ?? '') ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php elseif (!$properties): ?>
    <div class="alert alert-light border">No properties found. Import seed data.</div>
  <?php else: ?>
  <div class="table-wrapper">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="ps-4 section-label py-3">Property</th>
            <th class="section-label">Status</th>
            <th class="section-label">Nightly Price</th>
            <th class="section-label">Rating</th>
            <th class="section-label text-end pe-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($properties as $p): ?>
          <?php $fallbackImage = default_property_image_url(((int)($p['property_id'] ?? 1) % 10) + 1); ?>
          <tr>
            <td class="ps-4">
              <a href="index.php?module=user&page=property-detail&id=<?= e($p['property_id']) ?>"
                 class="text-decoration-none text-reset d-flex align-items-center gap-3">
                <div class="rounded overflow-hidden border flex-shrink-0" style="width:72px;height:52px;background:#f0f0f0;">
                  <?php if ($p['image_url']): ?>
                  <img src="<?= e(safe_media_url($p['image_url'], $fallbackImage)) ?>" alt="<?= e($p['title']) ?>"
                       style="width:100%;height:100%;object-fit:cover;"
                       onerror="this.style.display='none';this.parentNode.innerHTML+='<span style=\'font-size:11px;color:#aaa;display:flex;align-items:center;justify-content:center;height:100%\'>No Image</span>'">
                  <?php endif; ?>
                </div>
                <div>
                  <div class="fw-semibold"><?= e($p['title']) ?></div>
                  <div class="text-muted small d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size:14px;">location_on</span>
                    <?= e(trim(($p['city']??'').', '.($p['state']??''), ', ')) ?>
                  </div>
                </div>
              </a>
            </td>
            <td>
              <span class="badge <?= (int)$p['is_active']===1 ? 'badge-published' : 'badge-inactive' ?> rounded-pill d-flex align-items-center gap-1" style="width:fit-content;">
                <span class="rounded-circle" style="width:6px;height:6px;background:<?= (int)$p['is_active']===1 ? '#198754' : '#6c757d' ?>;"></span>
                <?= (int)$p['is_active']===1 ? 'Published' : 'Inactive' ?>
              </span>
            </td>
            <td>
              <div class="fw-semibold"><?= money($p['price_per_night']) ?></div>
              <div class="text-muted small">per night</div>
            </td>
            <td>
              <span class="d-flex align-items-center gap-1 text-warning fw-semibold small">
                <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 1;">star</span>
                <?= number_format((float)$p['rating'],2) ?> (<?= e($p['review_count']) ?>)
              </span>
            </td>
            <td class="pe-4 text-end">
              <a href="<?= htmlspecialchars(admin_page_url('properties', ['property_id' => $p['property_id']]), ENT_QUOTES, 'UTF-8') ?>"
                 class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 me-2">
                <span class="material-symbols-outlined" style="font-size:16px;">visibility</span> View
              </a>
              <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                onclick="openEditModal(<?= htmlspecialchars(json_encode([
                  'property_id'=>$p['property_id'],'title'=>$p['title'],
                  'price_per_night'=>$p['price_per_night'],'is_active'=>$p['is_active'],
                  'city'=>$p['city']??'','state'=>$p['state']??'','country'=>$p['country']??'',
                ]),ENT_QUOTES) ?>)">
                <span class="material-symbols-outlined" style="font-size:16px;">edit</span> Edit
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="px-4 py-3 border-top bg-light">
      <small class="text-muted">Showing <?= count($properties) ?> of <?= e($stats['total'] ?? count($properties)) ?> properties</small>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:1rem;">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Property</h5>
        <button type="button" class="btn-close" onclick="closeEditModal()"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" method="POST" action="<?= htmlspecialchars(admin_page_url('properties'), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="property_action" value="update">
          <input type="hidden" name="property_id" id="edit_property_id">
          <div class="mb-3">
            <label class="form-label small text-muted">Property Title</label>
            <input type="text" name="title" id="edit_title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small text-muted">Price per Night (₹)</label>
            <div class="input-group">
              <span class="input-group-text">₹</span>
              <input type="number" name="price_per_night" id="edit_price" class="form-control" required min="1" step="0.01">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small text-muted">Location</label>
            <p id="edit_location" class="form-control bg-light text-muted mb-0"></p>
          </div>
          <div class="mb-4 d-flex align-items-center justify-content-between p-3 border rounded">
            <div>
              <p class="fw-semibold mb-0 small">Listing Status</p>
              <p class="text-muted mb-0" style="font-size:.8rem;">Toggle to publish or deactivate</p>
            </div>
            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1" onchange="updateToggleLabel(this.checked)">
              <label class="form-check-label" id="toggleLabel" for="edit_is_active">Inactive</label>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="closeEditModal()">Cancel</button>
            <button type="submit" class="btn btn-primary d-flex align-items-center gap-1">
              <span class="material-symbols-outlined" style="font-size:16px;">save</span> Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
