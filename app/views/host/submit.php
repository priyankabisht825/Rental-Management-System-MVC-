<?php
$error   = $pageData['error']   ?? '';
$success = $pageData['success'] ?? '';
?>

<!-- Page Header -->
<section class="pt-5 mt-5">
    <div class="container pt-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold display-4">List Your Property</h1>
            <p class="text-muted fs-5">Fill in the details below to reach thousands of potential buyers.</p>
        </div>
    </div>
</section>

<!-- Submission Form -->
<section class="pb-5">
    <div class="container">
        <div class="glass-card p-4 p-md-5 mx-auto" style="max-width: 900px;">

            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($success, ENT_QUOTES) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error, ENT_QUOTES) ?>
                </div>
            <?php endif; ?>

            <form id="propertyForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>

                <!-- Basic Information -->
                <div class="mb-5">
                    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Basic Information</h4>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-semibold">Property Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-premium" id="title"
                                   placeholder="e.g. Modern Apartment in Downtown"
                                   value="<?= htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please provide a property title.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-semibold">Price per Night (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control form-control-premium" id="price"
                                   placeholder="e.g. 150" min="1" step="0.01"
                                   value="<?= htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please provide a valid price.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="listing_status" class="form-label fw-semibold">Listing Status</label>
                            <input type="hidden" name="listing_status" value="For Rent">
                            <input type="text" class="form-control form-control-premium bg-light" value="For Rent" disabled>
                        </div>
                    </div>
                </div>

                <!-- Property Details -->
                <div class="mb-5">
                    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Property Details</h4>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="property_type" class="form-label fw-semibold">Property Type <span class="text-danger">*</span></label>
                            <select name="property_type" id="property_type" class="form-select form-control-premium" required>
                                <option value="">-- Select Type --</option>
                                <?php foreach (['Villa','Apartment','Family House','Studio','Penthouse','Condo'] as $t): ?>
                                    <option value="<?= $t ?>" <?= (($_POST['property_type'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a property type.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="beds" class="form-label fw-semibold">Bedrooms <span class="text-danger">*</span></label>
                            <input type="number" name="beds" id="beds" class="form-control form-control-premium"
                                   placeholder="e.g. 2" min="0" max="20"
                                   value="<?= htmlspecialchars($_POST['beds'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please enter number of bedrooms.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="baths" class="form-label fw-semibold">Bathrooms <span class="text-danger">*</span></label>
                            <input type="number" name="baths" id="baths" class="form-control form-control-premium"
                                   placeholder="e.g. 1" min="0" max="20"
                                   value="<?= htmlspecialchars($_POST['baths'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please enter number of bathrooms.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="area_sqft" class="form-label fw-semibold">Area (sqft) <span class="text-danger">*</span></label>
                            <input type="number" name="area_sqft" id="area_sqft" class="form-control form-control-premium"
                                   placeholder="e.g. 900" min="1"
                                   value="<?= htmlspecialchars($_POST['area_sqft'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please enter the property area.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Amenities</label>
                            <div class="row g-2 pt-1">
                                <?php
                                $amenityOptions = ['WiFi','Pool','Parking','Air Conditioning','Heating','Gym','Garden','Security','Fireplace','Cable TV','Smart Home','Concierge','Doorman'];
                                $selectedAmenities = (array)($_POST['amenities'] ?? []);
                                foreach ($amenityOptions as $am):
                                ?>
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]"
                                               value="<?= $am ?>" id="am_<?= str_replace(' ','_',$am) ?>"
                                               <?= in_array($am, $selectedAmenities) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="am_<?= str_replace(' ','_',$am) ?>"><?= $am ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-5">
                    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Location Details</h4>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="city" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control form-control-premium" id="city"
                                   placeholder="e.g. Shimla"
                                   value="<?= htmlspecialchars($_POST['city'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please provide a city.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control form-control-premium" id="state"
                                   placeholder="e.g. Himachal Pradesh"
                                   value="<?= htmlspecialchars($_POST['state'] ?? '', ENT_QUOTES) ?>" required>
                            <div class="invalid-feedback">Please provide a state.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="country" class="form-label fw-semibold">Country</label>
                            <input type="text" name="country" class="form-control form-control-premium" id="country"
                                   placeholder="India"
                                   value="<?= htmlspecialchars($_POST['country'] ?? 'India', ENT_QUOTES) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="pincode" class="form-label fw-semibold">Pincode</label>
                            <input type="text" name="pincode" class="form-control form-control-premium" id="pincode"
                                   placeholder="e.g. 248001" maxlength="10"
                                   value="<?= htmlspecialchars($_POST['pincode'] ?? '', ENT_QUOTES) ?>">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-5">
                    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Description</h4>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Property Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control form-control-premium" id="description"
                                  rows="5" placeholder="Tell us about your property — features, amenities, surroundings..." required><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES) ?></textarea>
                        <div class="invalid-feedback">Please provide a description.</div>
                    </div>
                </div>

                <!-- Property Images -->
                <div class="mb-5">
                    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Property Images</h4>
                    <div class="mb-3">
                        <label for="property_image" class="form-label fw-semibold">Upload Property Images</label>
                        <input type="file" name="property_images[]" id="property_image"
                               class="form-control form-control-premium"
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               multiple>
                        <div class="form-text text-muted">
                            Select multiple images (JPG, PNG, WEBP — max 5MB each). First image will be the primary photo.
                        </div>
                        <div id="imagePreviewWrapper" class="mt-3 d-none">
                            <p class="fw-semibold mb-2 small text-muted">Preview:</p>
                            <div id="imagePreviewContainer" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>
                </div>

                <p class="text-muted small mb-4">
                    <i class="fas fa-info-circle me-1"></i>
                    After submission, your property will be reviewed by the admin team. You will be notified once it is approved and goes live on the site.
                </p>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-5 py-3 fs-5 w-100 w-md-auto">
                        <i class="fas fa-paper-plane me-2"></i> Submit Property
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>

<script>
(function () {
    'use strict';

    // Bootstrap validation
    var form = document.getElementById('propertyForm');
    form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);

    // Image preview on file select
    var fileInput   = document.getElementById('property_image');
    var previewWrap = document.getElementById('imagePreviewWrapper');
    var previewContainer = document.getElementById('imagePreviewContainer');

    fileInput.addEventListener('change', function () {
        var files = this.files;
        previewContainer.innerHTML = '';
        if (!files.length) {
            previewWrap.classList.add('d-none');
            return;
        }

        previewWrap.classList.remove('d-none');
        Array.from(files).forEach(function (file, idx) {
            if (file.size > 5 * 1024 * 1024) {
                alert(file.name + ' is too large! Max 5MB allowed.');
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                var wrapper = document.createElement('div');
                wrapper.style.cssText = 'position:relative;';
                var img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'rounded border';
                img.style.cssText = 'width:120px;height:90px;object-fit:cover;';
                if (idx === 0) {
                    var badge = document.createElement('span');
                    badge.className = 'badge bg-primary position-absolute top-0 start-0 m-1';
                    badge.textContent = 'Primary';
                    wrapper.appendChild(badge);
                }
                wrapper.appendChild(img);
                previewContainer.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    });
})();
</script>