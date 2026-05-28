<?php
$properties = $pageData['properties'] ?? [];
?>

<section class="pt-5 mt-5">
    <div class="container pt-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold display-5">My Properties</h1>
                <p class="text-muted mb-0">Properties you have submitted for listing.</p>
            </div>
            <a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                + Submit New Property
            </a>
        </div>

        <?php if (!empty($_GET['removed'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Property removed successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($properties)): ?>
            <div class="glass-card p-5 text-center">
                <span style="font-size:3rem;"><i class="fas fa-house me-1"></i></span>
                <h4 class="fw-bold mt-3">No properties yet</h4>
                <p class="text-muted">You have not submitted any properties. Start by submitting your first property!</p>
                <a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary mt-2">Submit a Property</a>
            </div>
        <?php else: ?>
            <div class="table-responsive glass-card p-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Price / Night</th>
                            <th>Status</th>
                            <th>Submitted On</th>
                            <th>View</th>
                            <th>Edit</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $i => $p): ?>
                        <tr>
                            <td class="ps-3"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['title'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars(($p['city'] ?? '') . ', ' . ($p['state'] ?? ''), ENT_QUOTES) ?></td>
                            <td>₹<?= number_format((float)$p['price_per_night'], 0) ?></td>
                            <td>
                                <?php if ((int)$p['is_active'] === 1): ?>
                                    <span class="badge bg-success">Live on site <i class="fas fa-check ms-1"></i></span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending admin approval</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($userPageUrl('property-detail', ['id' => (int) $p['property_id']]), ENT_QUOTES, 'UTF-8') ?>"
                                   class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" target="_blank">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                            <td>
                                <a href="<?= htmlspecialchars($hostPageUrl('edit-property', ['id' => (int) $p['property_id']]), ENT_QUOTES, 'UTF-8') ?>"
                                 class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1">
                                     <i class="fas fa-pencil"></i> Edit
                                 </a>
                            </td>
                            <td>
                                <form method="POST" action="<?= htmlspecialchars($hostPageUrl('remove-property'), ENT_QUOTES, 'UTF-8') ?>"
                                      onsubmit="return confirm('Are you sure you want to remove this property? This cannot be undone.')">
                                    <input type="hidden" name="property_id" value="<?= (int)$p['property_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
