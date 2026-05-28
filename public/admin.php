<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/controllers/auth/AuthController.php';
require_once __DIR__ . '/../app/controllers/admin/AdminController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = preg_replace('/[^a-z-]/', '', strtolower($_GET['page'] ?? 'login')) ?: 'login';
$params = $_GET;
unset($params['page']);

$authPages = ['login', 'forgot-password', 'reset-password', 'logout'];
$targetUrl = in_array($page, $authPages, true)
    ? auth_page_url($page, $params)
    : admin_page_url($page, $params);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $requestUrl = rtrim(URLROOT, '/') . current_request_path();
    $query = $_SERVER['QUERY_STRING'] ?? '';
    if ($query !== '') {
        $requestUrl .= '?' . $query;
    }

    if ($targetUrl !== $requestUrl) {
        header('Location: ' . $targetUrl, true, 302);
        exit;
    }
}

$auth = new AuthController();

if ($page === 'logout') {
    $auth->logout();
    exit;
}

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

if ($page === 'login' || empty($_SESSION['logged_in'])) {
    $_SERVER['REQUEST_METHOD'] === 'POST'
        ? $auth->processLogin()
        : $auth->showLogin();
    exit;
}

AuthController::requireLogin();
(new AdminController())->show($page);
