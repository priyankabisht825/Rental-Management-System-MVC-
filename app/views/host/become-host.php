<?php
$hostStatus = $pageData['host_status'] ?? 'none';
$message    = $pageData['message']     ?? '';
$error      = $pageData['error']       ?? '';
?>

<section class="pt-5 mt-5">
    <div class="container pt-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold display-4">Become a Host</h1>
            <p class="text-muted fs-5">List your property and earn with Real Spaces.</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success text-center" role="alert">
                <?= htmlspecialchars($message, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <div class="glass-card p-4 p-md-5 mx-auto" style="max-width:600px;">

            <?php if ($hostStatus === 'approved'): ?>
                <div class="text-center">
                    <span style="font-size:3rem;"><i class="fas fa-party-horn me-1"></i></span>
                    <h4 class="fw-bold mt-3">You are already an approved host!</h4>
                    <p class="text-muted">You can submit and manage your properties.</p>
                    <a href="<?= htmlspecialchars($hostPageUrl('submit'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary mt-2">Submit a Property</a>
                    <a href="<?= htmlspecialchars($hostPageUrl('my-properties'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary mt-2 ms-2">My Properties</a>
                </div>

            <?php elseif ($hostStatus === 'pending'): ?>
                <div class="text-center">
                    <span style="font-size:3rem;"><i class="fas fa-hourglass-half me-1"></i></span>
                    <h4 class="fw-bold mt-3">Your request is under review</h4>
                    <p class="text-muted">The admin will review your request and notify you by email. This usually takes 1–2 business days.</p>
                </div>

            <?php elseif ($hostStatus === 'rejected'): ?>
                <div class="text-center">
                    <span style="font-size:3rem;"><i class="fas fa-circle-xmark me-1"></i></span>
                    <h4 class="fw-bold mt-3">Your previous request was not approved</h4>
                    <p class="text-muted">You may submit a new request or contact support for assistance.</p>
                    <form method="POST">
                        <button type="submit" class="btn btn-primary mt-3">Submit a New Request</button>
                    </form>
                </div>

            <?php else: ?>
                <div class="text-center mb-4">
                    <span style="font-size:3rem;"><i class="fas fa-house me-1"></i></span>
                    <h4 class="fw-bold mt-3">Ready to become a host?</h4>
                    <p class="text-muted">Submit your request below. The admin will review and approve you. Once approved, you can list your properties.</p>
                </div>
                <form method="POST">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Host Request</button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>
</section>
