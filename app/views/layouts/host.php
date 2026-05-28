<?php
$assetBase = $assetBase ?? 'assets';
$imageBase = $assetBase . '/images/user';
$pageTitle = $pageTitle ?? 'Real Spaces | Host';
$bodyClass = trim('host-page ' . ($bodyClass ?? ''));
$userPageUrl = static function (string $page, array $params = []): string {
    return user_page_url($page, $params);
};
$hostPageUrl = static function (string $page, array $params = []): string {
    return host_page_url($page, $params);
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/host/home.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/host/pages.css" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
    <?php require __DIR__ . '/../components/host/navbar.php'; ?>

    <?php require $viewPath; ?>

    <?php require __DIR__ . '/../components/host/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/js/host/home.js"></script>
</body>
</html>
