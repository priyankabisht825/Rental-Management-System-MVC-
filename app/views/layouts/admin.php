<?php

$assetBase = rtrim(URLROOT, '/') . '/assets';
$adminTheme = $_SESSION['admin_theme'] ?? ($pageData['admin']['theme'] ?? 'light');
$adminTheme = in_array($adminTheme, ['light', 'dark'], true) ? $adminTheme : 'light';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= htmlspecialchars($adminTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Spaces Admin - <?= htmlspecialchars($pageMeta['label']) ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8F%A0%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $assetBase ?>/css/admin.css" rel="stylesheet">
</head>
<body data-page="<?= htmlspecialchars($currentPage ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <div class="d-flex" style="min-height:100vh;overflow-x:hidden;width:100vw;">
        <?php require __DIR__ . '/../components/admin/sidebar.php'; ?>
        <main class="flex-grow-1 d-flex flex-column overflow-hidden" style="min-width:0;">
            <?php require __DIR__ . '/../components/admin/navbar.php'; ?>
            <div class="flex-grow-1 overflow-auto">
                <?php require $viewPath; ?>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $assetBase ?>/js/admin/icon-shim.js"></script>
    <script type="module" src="<?= $assetBase ?>/js/admin/app.js"></script>
</body>
</html>
