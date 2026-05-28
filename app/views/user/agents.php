<?php
$agents  = $pageData['agents']   ?? [];
$search  = $pageData['search']   ?? '';
$dbError = $pageData['db_error'] ?? '';

$agentDetailUrl = static fn(int $id): string =>
    user_page_url('agent-detail', ['id' => $id]);
?>

<!-- Header -->
<header class="agents-header">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Our Expert Agents</h1>
        <p class="lead opacity-75">Work with the best in the industry to find your dream property.</p>
    </div>
</header>

<?php if ($dbError): ?>
<div class="alert alert-warning rounded-0 mb-0 text-center small">
    Could not load agent data. (<?= htmlspecialchars($dbError, ENT_QUOTES) ?>)
</div>
<?php endif; ?>

<div class="container py-5">
    <div class="row g-4">

        <!-- ── Main Content ── -->
        <div class="col-lg-8">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="fw-bold h4 mb-0">Meet Our Team</h2>
                    <small class="text-muted"><?= count($agents) ?> agent<?= count($agents) !== 1 ? 's' : '' ?> found</small>
                </div>
                <a href="<?= $userPageUrl('register') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                    Become an Agent
                </a>
            </div>

            <!-- Agent Search -->
            <form method="GET" action="<?= htmlspecialchars($userPageUrl('agents'), ENT_QUOTES, 'UTF-8') ?>" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-premium"
                           placeholder="Search agents by name or title…"
                           value="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search me-1"></i>Search</button>
                    <?php if ($search): ?>
                        <a href="<?= $userPageUrl('agents') ?>" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Agent List -->
            <div class="agent-list">
                <?php if (empty($agents)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No agents found</h4>
                        <?php if ($search): ?>
                            <p class="text-muted">No agents match "<?= htmlspecialchars($search, ENT_QUOTES) ?>".</p>
                            <a href="<?= $userPageUrl('agents') ?>" class="btn btn-primary">View All Agents</a>
                        <?php else: ?>
                            <p class="text-muted">No agents registered yet.</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php
                    $defaultPhoto = default_user_avatar_url();
                    foreach ($agents as $idx => $agent):
                        $photo     = !empty($agent['photo_url']) ? $agent['photo_url'] : $defaultPhoto;
                        $expertise = is_array($agent['expertise']) ? $agent['expertise'] : (json_decode($agent['expertise'] ?? '[]', true) ?: []);
                        $rating    = round((float)($agent['avg_rating'] ?? 0), 1);
                        $propCount = (int)($agent['property_count'] ?? 0);
                        $detailUrl = $agentDetailUrl((int)$agent['agent_id']);
                    ?>
                    <div class="agent-card-horizontal glass-card">
                        <div class="row g-0">
                            <div class="col-md-3 d-flex align-items-center justify-content-center">
                                <div class="agent-image-box">
                                    <img src="<?= htmlspecialchars($photo, ENT_QUOTES) ?>"
                                         alt="<?= htmlspecialchars($agent['name'], ENT_QUOTES) ?>" loading="lazy">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="p-3 d-flex flex-column h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h3 class="fw-bold mb-0 h4">
                                                <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES) ?>"
                                                   class="text-decoration-none text-dark">
                                                    <?= htmlspecialchars($agent['name'], ENT_QUOTES) ?>
                                                </a>
                                            </h3>
                                            <p class="text-primary small fw-600 mb-0">
                                                <?= htmlspecialchars($agent['title'], ENT_QUOTES) ?>
                                            </p>
                                        </div>
                                        <div class="bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill small fw-bold">
                                            <?= $propCount ?> <?= $propCount === 1 ? 'Property' : 'Properties' ?>
                                        </div>
                                    </div>

                                    <?php if ($rating > 0): ?>
                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= round($rating) ? 'text-warning' : 'text-muted' ?> small"></i>
                                            <?php endfor; ?>
                                            <span class="small text-muted ms-1"><?= $rating ?>/5</span>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-muted mb-3 small">
                                        <?= htmlspecialchars(mb_substr($agent['bio'] ?? 'Experienced real estate professional.', 0, 160), ENT_QUOTES) ?>…
                                    </p>

                                    <?php if (!empty($expertise)): ?>
                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            <?php foreach (array_slice($expertise, 0, 3) as $tag): ?>
                                                <span class="badge bg-light text-dark border small">
                                                    <?= htmlspecialchars($tag, ENT_QUOTES) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                        <div class="agent-social-links">
                                            <?php if (!empty($agent['email'])): ?>
                                                <a href="mailto:<?= htmlspecialchars($agent['email'], ENT_QUOTES) ?>">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (!empty($agent['phone'])): ?>
                                                <a href="tel:<?= htmlspecialchars($agent['phone'], ENT_QUOTES) ?>">
                                                    <i class="fas fa-phone"></i>
                                                </a>
                                            <?php endif; ?>
                                            <!-- Chat Button -->
                                            <a href="<?= htmlspecialchars($userPageUrl('chat', ['agent_id' => (int) $agent['agent_id']]), ENT_QUOTES, 'UTF-8') ?>"
                                               title="Message <?= htmlspecialchars($agent['name'], ENT_QUOTES) ?>"
                                               class="text-primary">
                                                <i class="fas fa-comment-dots"></i>
                                            </a>
                                        </div>
                                        <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES) ?>"
                                           class="btn btn-primary btn-sm rounded-pill px-4">View Profile</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Sidebar ── -->
        <div class="col-lg-4">
            <div class="sidebar-premium">

                <!-- Quick property search -->
                <div class="glass-card p-4 mb-4">
                    <h4 class="fw-bold mb-3">Search Properties</h4>
                    <form method="GET" action="<?= htmlspecialchars($userPageUrl('grid-listing'), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="mb-3">
                            <input type="text" name="search" class="form-control form-control-premium" placeholder="Search…">
                        </div>
                        <div class="mb-3">
                            <select name="status" class="form-select form-control-premium">
                                <option value="">Any Status</option>
                                <option value="For Rent">For Rent</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-premium btn-primary-premium w-100">Search</button>
                    </form>
                </div>

                <!-- Stats card -->
                <div class="glass-card p-4">
                    <h4 class="fw-bold mb-3">Team Stats</h4>
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <p class="h3 fw-bold text-primary mb-0"><?= count($agents) ?></p>
                            <p class="small text-muted mb-0">Agents</p>
                        </div>
                        <div class="col-6">
                            <p class="h3 fw-bold text-primary mb-0">
                                <?= array_sum(array_column($agents, 'property_count')) ?>
                            </p>
                            <p class="small text-muted mb-0">Listings</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
