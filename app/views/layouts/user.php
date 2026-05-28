<?php
$assetBase = $assetBase ?? 'assets';
$imageBase = $assetBase . '/images/user';
$pageTitle = $pageTitle ?? 'Real Spaces | Premium Real Estate Experience';
$bodyClass = trim('user-page ' . ($bodyClass ?? ''));
$userPageUrl = static function (string $page, array $params = []): string {
    return user_page_url($page, $params);
};
$hostPageUrl = static function (string $page, array $params = []): string {
    return host_page_url($page, $params);
};
$flashToast = $_SESSION['flash_toast'] ?? null;
unset($_SESSION['flash_toast']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8F%A0%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/user/home.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/user/pages.css" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
    <?php require __DIR__ . '/../components/user/navbar.php'; ?>

    <?php require $viewPath; ?>

    <?php require __DIR__ . '/../components/user/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/js/user/home.js"></script>
    <?php if (is_array($flashToast) && !empty($flashToast['message'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.showToast) {
                    window.showToast(
                        <?= json_encode((string)$flashToast['message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                        <?= json_encode((string)($flashToast['type'] ?? 'info'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
                    );
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
