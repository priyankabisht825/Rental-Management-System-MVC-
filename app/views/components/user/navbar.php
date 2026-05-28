<?php

$userPageUrl = function ($page, $params = []) {
    return user_page_url($page, $params);
};
$hostPageUrl = function ($page, $params = []) {
    return host_page_url($page, $params);
};

$currentPage = $_GET['page'] ?? 'home';

$isLoggedIn  = !empty($_SESSION['user_id']);
$isHost      = $isLoggedIn && ($_SESSION['host_status'] ?? '') === 'approved';
$isPending   = $isLoggedIn && ($_SESSION['host_status'] ?? '') === 'pending';
$userName    = $isLoggedIn ? htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') : '';
$userAvatar  = $isLoggedIn ? trim((string) ($_SESSION['user_avatar'] ?? '')) : '';
$messageNotifyCount = 0;

if ($isLoggedIn) {
    require_once __DIR__ . '/../../../models/chat/ChatModel.php';
    try {
        $messageModel = new ChatModel();
        foreach ($messageModel->getRecentConversations((int) $_SESSION['user_id'], 20) as $conversation) {
            if ((int) ($conversation['unread_count'] ?? 0) > 0) {
                $messageNotifyCount++;
            }
        }
    } catch (Throwable $e) {
        $messageNotifyCount = 0;
    }
}

?>
<nav class="navbar navbar-expand-lg fixed-top user-navbar <?= $currentPage === 'home' ? '' : 'scrolled' ?>">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="<?= $userPageUrl('home') ?>">
            <span class="brand-accent">Real</span>Spaces
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#userNavbar" aria-controls="userNavbar"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>"
                        href="<?= $userPageUrl('home') ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>"
                        href="<?= $userPageUrl('about') ?>">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['grid-listing','property-detail']) ? 'active' : '' ?>"
                        href="<?= $userPageUrl('grid-listing') ?>">Properties</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['agents','agent-detail']) ? 'active' : '' ?>"
                        href="<?= $userPageUrl('agents') ?>">Agents</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>"
                        href="<?= $userPageUrl('contact') ?>">Contact</a>
                </li>

                <!-- Account Menu -->
                <li class="nav-item dropdown ms-lg-2 mt-3 mt-lg-0">
                    <button class="btn account-menu-btn dropdown-toggle" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open user menu">
                        <i class="fas fa-bars"></i>
                        <span class="account-avatar">
                            <?php if ($userAvatar !== ''): ?>
                                <img src="<?= htmlspecialchars($userAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $userName !== '' ? $userName : 'User avatar' ?>">
                            <?php else: ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end account-dropdown border-0 shadow-lg">

                        <?php if ($isLoggedIn): ?>
                            <!-- Logged in user -->
                            <li>
                                <span class="dropdown-item fw-semibold text-primary">
                                    <i class="fas fa-user me-1"></i> <?= $userName ?>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="<?= $userPageUrl('chat') ?>">
                                    <span><i class="fa-regular fa-message me-2"></i>Messages</span>
                                    <?php if ($messageNotifyCount > 0): ?>
                                        <span class="dropdown-message-badge"><?= $messageNotifyCount > 9 ? '9+' : $messageNotifyCount ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="<?= $userPageUrl('my-profile') ?>"><i class="fas fa-user-pen me-2"></i>My Profile</a></li>
                            <?php if ($isHost): ?>
                                <!-- HOST options -->
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('dashboard') ?>"><i class="fas fa-house-chimney me-1"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('my-profile') ?>"><i class="fas fa-user me-1"></i> My Profile</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('submit') ?>"><i class="fas fa-house me-1"></i> Submit Property</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('my-properties') ?>"><i class="fas fa-clipboard-list me-1"></i> My Properties</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('my-earnings') ?>"><i class="fas fa-sack-dollar me-1"></i> My Earnings</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('my-guests') ?>"><i class="fas fa-users me-1"></i> My Guests</a></li>
                                <li><a class="dropdown-item" href="<?= $userPageUrl('my-bookings') ?>"><i class="fas fa-calendar-days me-1"></i> My Bookings</a></li>
                            <?php elseif ($isPending): ?>
                                <!-- PENDING HOST options -->
                                <li><a class="dropdown-item text-warning disabled"><i class="fas fa-hourglass-half me-1"></i> Host Request Pending</a></li>
                                <li><a class="dropdown-item" href="<?= $userPageUrl('my-bookings') ?>"><i class="fas fa-calendar-days me-1"></i> My Bookings</a></li>
                            <?php else: ?>
                                <!-- NORMAL USER options -->
                                <li><a class="dropdown-item" href="<?= $userPageUrl('my-bookings') ?>"><i class="fas fa-calendar-days me-1"></i> My Bookings</a></li>
                                <li><a class="dropdown-item" href="<?= $userPageUrl('wishlist') ?>"><i class="fa-regular fa-heart me-2"></i>My Wishlist</a></li>
                                <li><a class="dropdown-item" href="<?= $hostPageUrl('become-host') ?>"><i class="fas fa-house me-1"></i> Become a Host</a></li>
                            <?php endif; ?>

                            <li><a class="dropdown-item" href="<?= $userPageUrl('contact') ?>"><i class="fas fa-circle-question me-1"></i> Help Centre</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $userPageUrl('logout') ?>"><i class="fas fa-right-from-bracket me-1"></i> Logout</a></li>

                        <?php else: ?>
                            <!-- Guest options -->
                            <li><a class="dropdown-item fw-semibold" href="<?= $userPageUrl('register') ?>">Sign up</a></li>
                            <li><a class="dropdown-item" href="<?= $userPageUrl('login') ?>">Log in</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $hostPageUrl('become-host') ?>"><i class="fas fa-house me-1"></i> Become a Host</a></li>
                            <li><a class="dropdown-item" href="<?= $userPageUrl('contact') ?>"><i class="fas fa-circle-question me-1"></i> Help Centre</a></li>
                        <?php endif; ?>

                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
