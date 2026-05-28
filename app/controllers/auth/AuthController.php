<?php
declare(strict_types=1);

require_once __DIR__ . '/../../models/user/UserModel.php';
require_once __DIR__ . '/../../services/HostMailer.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showLogin(): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();
        $error = '';
        $success = '';
       require __DIR__ . '/../../views/auth/login.php';
        exit;
    }

    public function processLogin(): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();

        $email = trim((string)($_POST['email'] ?? ''));
        $password = trim((string)($_POST['password'] ?? ''));

        if ($email === '' || $password === '') $this->renderLogin('Email and password required');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $this->renderLogin('Enter valid email address');

        $user = $this->userModel->findByEmail($email);
        if ($user === null || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->renderLogin('Email or password wrong.');
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
        $_SESSION['admin_avatar'] = $user['avatar_url'] ?? '';
        $_SESSION['admin_theme'] = $user['theme'] ?? 'light';

        $this->redirectToDashboard();
    }

    public function showForgotPassword(string $message = '', string $error = ''): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();
      require __DIR__ . '/../../views/auth/forgot-password.php';
        exit;
    }

    public function processForgotPassword(): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();

        $email = trim((string)($_POST['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->showForgotPassword('', 'Please enter a valid admin email address.');
        }

        $user = $this->userModel->findByEmail($email);
        $message = 'If this admin email exists, a password reset link has been sent.';

        if ($user !== null) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->savePasswordResetToken((int)$user['id'], $token);
            $resetLink = $this->buildResetLink($token);
            (new HostMailer())->sendPasswordResetMail($user, $resetLink);
        }

        $this->showForgotPassword($message, '');
    }

    public function showResetPassword(string $error = ''): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();

        $token = trim((string)($_GET['token'] ?? ''));
        if ($token === '' || !$this->userModel->findValidPasswordReset($token)) {
            $error = $error ?: 'This reset link is invalid or expired. Please request a new link.';
        }

       require __DIR__ . '/../../views/auth/reset-password.php';
        exit;
    }

    public function processResetPassword(): void
    {
        if ($this->isLoggedIn()) $this->redirectToDashboard();

        $token = trim((string)($_POST['token'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        $_GET['token'] = $token;

        $reset = $token !== '' ? $this->userModel->findValidPasswordReset($token) : null;
        if (!$reset) $this->showResetPassword('This reset link is invalid or expired. Please request a new link.');
        if ($password === '' || $confirmPassword === '') $this->showResetPassword('Please enter and confirm your new password.');
        if ($password !== $confirmPassword) $this->showResetPassword('New password and confirm password do not match.');
        if (strlen($password) < 8) $this->showResetPassword('Password must be at least 8 characters.');

        $this->userModel->updatePassword((int)$reset['admin_user_id'], password_hash($password, PASSWORD_BCRYPT));
        $this->userModel->markPasswordResetUsed((int)$reset['id']);

        $this->renderLogin('Password updated successfully. Please login with your new password.', false);
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
        header('Location: ' . auth_page_url('login'));
        exit;
    }

    public static function requireLogin(): void
    {
        if (empty($_SESSION['logged_in'])) {
            header('Location: ' . auth_page_url('login'));
            exit;
        }
    }

    private function isLoggedIn(): bool
    {
        return !empty($_SESSION['logged_in']);
    }

    private function redirectToDashboard(): void
    {
        header('Location: ' . admin_page_url('dashboard'));
        exit;
    }

    private function renderLogin(string $message, bool $isError = true): void
    {
        $error = $isError ? $message : '';
        $success = $isError ? '' : $message;
        require __DIR__ . '/../../views/auth/login.php';
        exit;
    }

    private function buildResetLink(string $token): string
    {
        return rtrim(URLROOT, '/') . '/admin/reset-password?token=' . urlencode($token);
    }
}
