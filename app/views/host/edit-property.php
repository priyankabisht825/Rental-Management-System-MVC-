<?php
$p        = $pageData['property'] ?? [];
$error    = $pageData['error']    ?? '';
$success  = $pageData['success']  ?? '';

$amenityList = ['WiFi','Parking','Pool','Air Conditioning','Heating','Gym','Garden','Security','Fireplace','Cable TV','Smart Home','Concierge','Doorman'];
$savedAmenities = [];
if (!empty($p['amenities'])) {
    $decoded = json_decode($p['amenities'], true);
    if (is_array($decoded)) {
        $savedAmenities = $decoded;
    } else {
        $savedAmenities = array_map('trim', explode(',', $p['amenities']));
    }
}

$existingImages = $p['images'] ?? [];  // [{image_id, image_url, is_primary}]
$propertyId     = (int)($p['property_id'] ?? 0);
$ajaxBase       = rtrim(URLROOT, '/') . '/host/';
?>

<div class="container" style="max-width:800px; margin:40px auto; padding:0 20px;">
    <h2 class="mb-4">Edit Property</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="editPropertyForm">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($p['title'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price / Night (₹)</label>
                <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($p['price_per_night'] ?? $p['price'] ?? '') ?>" min="1" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Beds</label>
                <input type="number" name="beds" class="form-control" value="<?= htmlspecialchars($p['beds'] ?? 0) ?>" min="0">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Baths</label>
                <input type="number" name="baths" class="form-control" value="<?= htmlspecialchars($p['baths'] ?? 0) ?>" min="0">
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($p['city'] ?? '') ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($p['state'] ?? '') ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($p['country'] ?? 'India') ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Pincode</label>
                <input type="text" name="pincode" class="form-control" maxlength="10"
                       value="<?= htmlspecialchars($p['pincode'] ?? '') ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Property Type</label>
                <select name="property_type" class="form-select">
                    <?php foreach (['Villa','Apartment','Family House','Studio','Penthouse','Condo'] as $type): ?>
                        <option value="<?= $type ?>" <?= ($p['property_type'] ?? '') === $type ? 'selected' : '' ?>><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Listing Status</label>
                <select name="listing_status" class="form-select">
                    <option value="For Rent" <?= ($p['listing_status'] ?? '') === 'For Rent' ? 'selected' : '' ?>>For Rent</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Area (sqft)</label>
                <input type="number" name="area_sqft" class="form-control" value="<?= htmlspecialchars($p['area_sqft'] ?? 0) ?>" min="0">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Amenities</label>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($amenityList as $amenity): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="amenities[]"
                               value="<?= $amenity ?>" id="am_<?= str_replace(' ','_',$amenity) ?>"
                               <?= in_array($amenity, $savedAmenities, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="am_<?= str_replace(' ','_',$amenity) ?>"><?= $amenity ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ── Property Images Section ── -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Property Images</label>

            <?php if (!empty($existingImages)): ?>
            <p class="text-muted small mb-2">
                <i class="fas fa-info-circle me-1"></i>
                The <strong>Primary</strong> thumbnail is displayed across the site.
                Click <strong>★ Set Primary</strong> to make any image the primary one.
                Click <strong>✕</strong> to remove an image.
            </p>

            <!-- Existing Images Grid -->
            <div id="existingImagesGrid" class="d-flex flex-wrap gap-3 mb-3">
                <?php foreach ($existingImages as $img): ?>
                <div class="img-thumb-wrapper position-relative" id="imgWrap_<?= (int)$img['image_id'] ?>"
                     style="display:inline-block;">
                    <img src="<?= htmlspecialchars($img['image_url'], ENT_QUOTES) ?>"
                         alt="Property image"
                         style="width:140px;height:100px;object-fit:cover;border-radius:8px;
                                border:3px solid <?= $img['is_primary'] ? '#0d6efd' : '#dee2e6' ?>;"
                         class="d-block img-thumb-preview"
                         id="imgPreview_<?= (int)$img['image_id'] ?>">

                    <!-- Primary badge -->
                    <?php if ($img['is_primary']): ?>
                    <span class="badge bg-primary position-absolute top-0 start-0 m-1"
                          id="primaryBadge_<?= (int)$img['image_id'] ?>"
                          style="font-size:0.65rem;">★ Primary</span>
                    <?php else: ?>
                    <span class="badge bg-secondary position-absolute top-0 start-0 m-1 d-none"
                          id="primaryBadge_<?= (int)$img['image_id'] ?>"
                          style="font-size:0.65rem;">★ Primary</span>
                    <?php endif; ?>

                    <!-- Delete button -->
                    <button type="button"
                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 p-0 delete-img-btn"
                            style="width:22px;height:22px;line-height:1;font-size:0.75rem;"
                            data-image-id="<?= (int)$img['image_id'] ?>"
                            data-property-id="<?= $propertyId ?>"
                            title="Delete image">✕</button>

                    <!-- Set Primary button (sirf non-primary ke liye) -->
                    <?php if (!$img['is_primary']): ?>
                    <button type="button"
                            class="btn btn-sm btn-outline-primary set-primary-btn"
                            style="width:140px;font-size:0.7rem;margin-top:4px;border-radius:0 0 8px 8px;"
                            data-image-id="<?= (int)$img['image_id'] ?>"
                            data-property-id="<?= $propertyId ?>">★ Set Primary</button>
                    <?php else: ?>
                    <div style="width:140px;height:28px;"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Add new images -->
            <label class="form-label text-muted small">Add new images (optional):</label>
            <input type="file" name="property_images[]" id="newImagesInput"
                   class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
            <div class="form-text text-muted">
                JPG, PNG, WEBP — max 5MB each. The first new image will become primary if there are no existing images.
                New images will be added alongside the existing ones and will not replace them.
            </div>

            <!-- New image previews -->
            <div id="newImagePreviewWrap" class="mt-3 d-none">
                <p class="small text-muted fw-semibold mb-1">New images preview:</p>
                <div id="newImagePreviewContainer" class="d-flex flex-wrap gap-2"></div>
            </div>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary">Update Property</button>
            <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>

    </form>
</div>

<script>
(function () {
    var ajaxBase = '<?= $ajaxBase ?>';

    // ── New image preview ──
    var newInput = document.getElementById('newImagesInput');
    var previewWrap = document.getElementById('newImagePreviewWrap');
    var previewContainer = document.getElementById('newImagePreviewContainer');

    newInput.addEventListener('change', function () {
        var files = this.files;
        previewContainer.innerHTML = '';
        if (!files.length) { previewWrap.classList.add('d-none'); return; }
        previewWrap.classList.remove('d-none');
        Array.from(files).forEach(function (file, idx) {
            if (file.size > 5 * 1024 * 1024) { alert(file.name + ' too large! Max 5MB.'); return; }
            var reader = new FileReader();
            reader.onload = function (e) {
                var wrap = document.createElement('div');
                wrap.style.cssText = 'position:relative;display:inline-block;';
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:120px;height:90px;object-fit:cover;border-radius:8px;border:2px solid #dee2e6;';
                if (idx === 0) {
                    var badge = document.createElement('span');
                    badge.className = 'badge bg-success position-absolute top-0 start-0 m-1';
                    badge.textContent = '+ New';
                    badge.style.fontSize = '0.65rem';
                    wrap.appendChild(badge);
                }
                wrap.appendChild(img);
                previewContainer.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    });

    // ── Delete image (AJAX) ──
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.delete-img-btn');
        if (!btn) return;

        var imageId    = btn.dataset.imageId;
        var propertyId = btn.dataset.propertyId;
        var wrap       = document.getElementById('imgWrap_' + imageId);

        if (!confirm('Do you want to permanently delete this image?')) return;

        fetch(ajaxBase + 'delete-image', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'image_id=' + imageId + '&property_id=' + propertyId
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                wrap.style.transition = 'opacity 0.3s';
                wrap.style.opacity = '0';
                setTimeout(function () { wrap.remove(); }, 300);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(function () { alert('Request failed. Please try again.'); });
    });

    // ── Set Primary (AJAX) ──
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.set-primary-btn');
        if (!btn) return;

        var imageId    = btn.dataset.imageId;
        var propertyId = btn.dataset.propertyId;

        fetch(ajaxBase + 'set-primary', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'image_id=' + imageId + '&property_id=' + propertyId
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                // Sab images reset karo
                document.querySelectorAll('.img-thumb-preview').forEach(function (img) {
                    img.style.borderColor = '#dee2e6';
                });
                document.querySelectorAll('[id^="primaryBadge_"]').forEach(function (b) {
                    b.classList.add('d-none');
                    b.classList.remove('bg-primary');
                    b.classList.add('bg-secondary');
                });
                document.querySelectorAll('.set-primary-btn').forEach(function (b) {
                    b.style.display = '';
                });

                // Selected image highlight karo
                var selImg = document.getElementById('imgPreview_' + imageId);
                if (selImg) selImg.style.borderColor = '#0d6efd';

                var selBadge = document.getElementById('primaryBadge_' + imageId);
                if (selBadge) {
                    selBadge.classList.remove('d-none', 'bg-secondary');
                    selBadge.classList.add('bg-primary');
                }

                btn.style.display = 'none';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(function () { alert('Request failed. Please try again.'); });
    });
})();
</script>
