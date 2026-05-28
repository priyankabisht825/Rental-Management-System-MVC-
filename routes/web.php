<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/controllers/auth/AuthController.php';
require_once __DIR__ . '/../app/controllers/admin/AdminController.php';
require_once __DIR__ . '/../app/controllers/user/UserController.php';
require_once __DIR__ . '/../app/controllers/host/HostController.php';
require_once __DIR__ . '/../app/controllers/chat/ChatController.php';

$hasLegacyRoute = isset($_GET['module'], $_GET['page']);
$resolvedRoute = null;
if (!$hasLegacyRoute) {
    $resolvedRoute = resolve_clean_route();
    if ($resolvedRoute !== null) {
        $_GET = array_merge($_GET, $resolvedRoute['params'], [
            'module' => $resolvedRoute['module'],
            'page' => $resolvedRoute['page'],
        ]);
    }
}

$module = $_GET['module'] ?? 'user';
$page   = $_GET['page']   ?? 'home';

if (
    $_SERVER['REQUEST_METHOD'] === 'GET'
    && isset($_GET['module'], $_GET['page'])
    && ($resolvedRoute !== null || $hasLegacyRoute)
) {
    $canonicalParams = $_GET;
    unset($canonicalParams['module'], $canonicalParams['page']);

    $canonicalUrl = route_url($module, $page, $canonicalParams);
    $requestUrl = rtrim(URLROOT, '/') . current_request_path();
    $requestQuery = $_SERVER['QUERY_STRING'] ?? '';
    if ($requestQuery !== '') {
        $requestUrl .= '?' . $requestQuery;
    }

    if ($canonicalUrl !== $requestUrl && !str_contains(current_request_path(), 'chat_ajax.php')) {
        header('Location: ' . $canonicalUrl, true, 301);
        exit;
    }
}


// AUTH ROUTES

if ($module === 'auth') {
    $auth = new AuthController();

    if ($page === 'logout') { $auth->logout(); exit; }

    if ($page === 'forgot-password') {
        $_SERVER['REQUEST_METHOD'] === 'POST'
            ? $auth->processForgotPassword()
            : $auth->showForgotPassword();
        exit;
    }

    if ($page === 'reset-password') {
        $_SERVER['REQUEST_METHOD'] === 'POST'
            ? $auth->processResetPassword()
            : $auth->showResetPassword();
        exit;
    }

    $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $auth->processLogin()
        : $auth->showLogin();
    exit;
}


// ADMIN ROUTES

if ($module === 'admin') {
    if (method_exists('AuthController', 'requireLogin')) {
        AuthController::requireLogin();
    }
    $admin = new AdminController();
    $admin->show($page);
    exit;
}

// USER ROUTES

if ($module === 'host') {
    $host = new HostController();

    switch ($page) {
        case 'dashboard':
            $host->dashboard();
            break;

        case 'become-host':
            $host->becomeHost();
            break;

        case 'submit':
            $host->submitProperty();
            break;

        case 'my-properties':
            $host->myProperties();
            break;

        case 'edit-property':
            $host->editProperty();
            break;    

        case 'my-earnings':
            $host->myEarnings();
            break;

        case 'my-bookings':
            $host->myBookings();
            break;

        case 'refund':
            $host->refund();
            break;

        case 'my-guests':
            $host->myGuests();
            break;

        case 'my-profile':
            $host->myProfile();
            break;

        case 'remove-property':
            $host->removeProperty();
            break;

        case 'delete-image':
            $host->deleteImage();
            break;

        case 'set-primary':
            $host->setPrimary();
            break;

        default:
            http_response_code(404);
            echo 'Host page not found.';
            break;
    }
    exit;
}

if ($module === 'user') {
    $user = new UserController();

    switch ($page) {
        case 'home':
            $user->index();
            break;

        case 'login':
            $user->login();
            break;

        case 'register':
            $user->register();
            break;

        case 'become-host':
        case 'submit':
        case 'my-properties':
        case 'my-earnings':
        case 'my-guests':
            header('Location: ' . URLROOT . '/index.php?module=host&page=' . urlencode($page));
            exit;

        // BOOKING
        case 'booking':
            $user->booking();
            break;

        case 'payment':
            $user->payment();
            break;

        case 'booking-confirmation':
            $user->bookingConfirmation();
            break;

        case 'my-bookings':
            $user->myBookings();
            break;

        case 'my-profile':
            $user->myProfile();
            break;

        case 'wishlist':
            $user->wishlist();
            break;

        case 'toggle-wishlist':
            $user->toggleWishlist();
            break;

        case 'cancel-booking':
            $user->cancelBooking();
            break;

        case 'submit-review':
            $user->submitReview();
            break;
        case 'chat':
            (new ChatController())->openChat();
            break;

        case 'send-contact':
            $user->sendContact();
            break;

        case 'forgot-password':
            $user->forgotPassword();
            break;

        case 'reset-password':
            $user->resetPassword();
            break;    

        case 'logout':
            $user->userLogout();
            break;

        default:
            $user->page($page);
            break;
    }
    exit;
}

http_response_code(404);
echo 'Module not found.';
