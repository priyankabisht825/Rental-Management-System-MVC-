<?php
declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($value): string
{
    return '₹' . number_format((float) $value, 2);
}

function shortDate(?string $date): string
{
    return $date ? date('M d, Y', strtotime($date)) : '-';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $letters = array_map(static fn (string $part): string => $part[0] ?? '', array_slice($parts, 0, 2));
    return strtoupper(implode('', $letters)) ?: 'RS';
}

function local_asset_url(string $path): string
{
    return rtrim(URLROOT, '/') . '/' . ltrim($path, '/');
}

function default_user_avatar_url(): string
{
    return local_asset_url('assets/images/user/img_avatar.png');
}

function default_property_image_url(int $variant = 1): string
{
    $variant = max(1, min(10, $variant));
    return local_asset_url('assets/images/user/property' . $variant . '.jpg');
}

function default_agent_photo_url(int $variant = 1): string
{
    $variant = max(1, min(4, $variant));
    return local_asset_url('assets/images/user/agent' . $variant . '.jpg');
}

function inline_avatar_url(string $name, string $background = '#2c4de1', string $foreground = '#ffffff'): string
{
    $safeName = trim($name) !== '' ? $name : 'Real Spaces';
    $label = initials($safeName);
    $svg = sprintf(
        '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><rect width="128" height="128" rx="64" fill="%s"/><text x="50%%" y="54%%" text-anchor="middle" dominant-baseline="middle" font-family="Arial,Segoe UI,sans-serif" font-size="44" font-weight="700" fill="%s">%s</text></svg>',
        htmlspecialchars($background, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($foreground, ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
    );

    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

function safe_media_url(?string $url, string $fallback = ''): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return $fallback;
    }

    if (
        str_starts_with($url, 'data:') ||
        str_starts_with($url, 'blob:')
    ) {
        return $url;
    }

    if (str_starts_with($url, '/')) {
        $publicFile = defined('ROOTPATH') ? ROOTPATH . '/public' . $url : '';
        if ($publicFile !== '' && !file_exists($publicFile)) {
            return $fallback;
        }
        return rtrim(URLROOT, '/') . $url;
    }

    if (!preg_match('#^https?://#i', $url)) {
        $publicFile = defined('ROOTPATH') ? ROOTPATH . '/public/' . ltrim($url, '/') : '';
        if ($publicFile !== '' && !file_exists($publicFile)) {
            return $fallback;
        }
        return local_asset_url($url);
    }

    $sourceHost = parse_url($url, PHP_URL_HOST);
    $appHost = parse_url((string) URLROOT, PHP_URL_HOST);
    if (is_string($sourceHost) && is_string($appHost) && strcasecmp($sourceHost, $appHost) === 0) {
        $sourcePath = parse_url($url, PHP_URL_PATH);
        if (is_string($sourcePath) && $sourcePath !== '') {
            $publicFile = defined('ROOTPATH') ? ROOTPATH . '/public' . $sourcePath : '';
            if ($publicFile !== '' && file_exists($publicFile)) {
                return $url;
            }

            $uploadsPos = strpos($sourcePath, '/uploads/');
            if ($uploadsPos !== false) {
                $uploadPath = substr($sourcePath, $uploadsPos);
                $uploadFile = defined('ROOTPATH') ? ROOTPATH . '/public' . $uploadPath : '';
                if ($uploadFile !== '' && file_exists($uploadFile)) {
                    return rtrim(URLROOT, '/') . $uploadPath;
                }
            }
        }

        return $fallback;
    }

    return $url;
}

function safe_avatar_url(?string $url, string $name, string $background = '#2c4de1'): string
{
    return safe_media_url($url, inline_avatar_url($name, $background));
}

function emptyState(string $message): void
{
    echo '<div class="alert alert-light border text-muted">' . e($message) . '</div>';
}

function dbError(array $pageData): bool
{
    if (!isset($pageData['db_error'])) {
        return false;
    }
    echo '<div class="m-4 alert alert-danger">';
    echo '<strong>Database data is not available yet.</strong><br>';
    echo 'Import <code>database/schema.sql</code> and then refresh. Error: ' . e($pageData['db_error']);
    echo '</div>';
    return true;
}

function statusClass(string $s): string
{
    if ($s === 'approved') {
        return 'badge-confirmed';
    }
    if ($s === 'rejected') {
        return 'badge-cancelled';
    }
    return 'badge-pending';
}

function payStatusClass(string $s): string
{
    if ($s === 'success') {
        return 'badge-confirmed';
    }
    if ($s === 'failed') {
        return 'badge-cancelled';
    }
    return 'badge-pending';
}

function route_url(string $module = 'user', string $page = 'home', array $params = []): string
{
    $path = match ([$module, $page]) {
        ['auth', 'login'] => 'admin/login',
        ['auth', 'forgot-password'] => 'admin/forgot-password',
        ['auth', 'reset-password'] => 'admin/reset-password',
        ['auth', 'logout'] => 'admin/logout',

        ['admin', 'dashboard'] => 'admin/dashboard',
        ['admin', 'users'] => 'admin/users',
        ['admin', 'properties'] => 'admin/properties',
        ['admin', 'bookings'] => 'admin/bookings',
        ['admin', 'payments'] => 'admin/payments',
        ['admin', 'reviews'] => 'admin/reviews',
        ['admin', 'settings'] => 'admin/settings',
        ['admin', 'search'] => 'admin/search',

        ['user', 'home'], ['user', 'index'] => 'home',
        ['user', 'about'] => 'about',
        ['user', 'contact'] => 'contact',
        ['user', 'send-contact'] => 'contact/send',
        ['user', 'agents'] => 'agents',
        ['user', 'agent-detail'] => 'agents/' . (int) ($params['id'] ?? 0),
        ['user', 'grid-listing'] => 'properties',
        ['user', 'pricing'] => 'pricing',
        ['user', 'property-detail'] => 'property/' . (int) ($params['id'] ?? 0),
        ['user', 'login'] => 'login',
        ['user', 'register'] => 'register',
        ['user', 'booking'] => isset($params['id']) ? 'booking/' . (int) $params['id'] : 'booking',
        ['user', 'payment'] => 'payment',
        ['user', 'booking-confirmation'] => 'booking-confirmation',
        ['user', 'my-bookings'] => 'my-bookings',
        ['user', 'my-profile'] => 'my-profile',
        ['user', 'wishlist'] => 'wishlist',
        ['user', 'toggle-wishlist'] => 'wishlist/toggle',
        ['user', 'cancel-booking'] => 'booking/cancel',
        ['user', 'submit-review'] => 'review/submit',
        ['user', 'chat'] => 'chat',
        ['user', 'forgot-password'] => 'forgot-password',
        ['user', 'reset-password'] => 'reset-password',
        ['user', 'logout'] => 'logout',

        ['host', 'dashboard'] => 'host/dashboard',
        ['host', 'become-host'] => 'host/become-host',
        ['host', 'submit'] => 'host/submit',
        ['host', 'my-properties'] => 'host/my-properties',
        ['host', 'edit-property'] => 'host/edit-property',
        ['host', 'my-earnings'] => 'host/my-earnings',
        ['host', 'my-bookings'] => 'host/my-bookings',
        ['host', 'refund'] => 'host/refund',
        ['host', 'my-guests'] => 'host/my-guests',
        ['host', 'my-profile'] => 'host/my-profile',
        ['host', 'remove-property'] => 'host/remove-property',
        ['host', 'delete-image'] => 'host/delete-image',
        ['host', 'set-primary'] => 'host/set-primary',
        default => 'index.php?module=' . rawurlencode($module) . '&page=' . rawurlencode($page),
    };

    unset($params['module'], $params['page']);

    if (str_contains($path, '?')) {
        parse_str((string) parse_url($path, PHP_URL_QUERY), $fallbackQuery);
        $path = (string) parse_url($path, PHP_URL_PATH);
        $params = array_merge($fallbackQuery, $params);
    }

    foreach (['id'] as $consumed) {
        if (preg_match('#/(?:\d+)$#', $path)) {
            unset($params[$consumed]);
        }
    }

    $query = http_build_query(array_filter(
        $params,
        static fn ($value): bool => $value !== null && $value !== ''
    ));

    $url = rtrim(URLROOT, '/');
    if ($path !== '') {
        $url .= '/' . ltrim($path, '/');
    } else {
        $url .= '/';
    }

    return $query !== '' ? $url . '?' . $query : $url;
}

function user_page_url(string $page, array $params = []): string
{
    return route_url('user', $page, $params);
}

function admin_page_url(string $page, array $params = []): string
{
    return route_url('admin', $page, $params);
}

function auth_page_url(string $page, array $params = []): string
{
    return route_url('auth', $page, $params);
}

function host_page_url(string $page, array $params = []): string
{
    return route_url('host', $page, $params);
}

function current_request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($path) ? $path : '/';
    $path = rawurldecode($path);
    $basePath = defined('BASEPATH') ? (string) BASEPATH : '';

    if ($basePath !== '' && str_starts_with($path, $basePath)) {
        $path = substr($path, strlen($basePath)) ?: '/';
    }

    return '/' . ltrim($path, '/');
}

function resolve_clean_route(?string $path = null): ?array
{
    $normalized = trim($path ?? current_request_path(), '/');
    if ($normalized === '' || $normalized === 'index.php' || $normalized === 'public/index.php') {
        return ['module' => 'user', 'page' => 'home', 'params' => []];
    }

    if (preg_match('#^property/(\d+)$#', $normalized, $matches)) {
        return ['module' => 'user', 'page' => 'property-detail', 'params' => ['id' => (int) $matches[1]]];
    }

    if (preg_match('#^agents/(\d+)$#', $normalized, $matches)) {
        return ['module' => 'user', 'page' => 'agent-detail', 'params' => ['id' => (int) $matches[1]]];
    }

    if (preg_match('#^booking/(\d+)$#', $normalized, $matches)) {
        return ['module' => 'user', 'page' => 'booking', 'params' => ['id' => (int) $matches[1]]];
    }

    $map = [
        'admin/login' => ['auth', 'login'],
        'admin/forgot-password' => ['auth', 'forgot-password'],
        'admin/reset-password' => ['auth', 'reset-password'],
        'admin/logout' => ['auth', 'logout'],
        'admin' => ['admin', 'dashboard'],
        'admin/dashboard' => ['admin', 'dashboard'],
        'admin/users' => ['admin', 'users'],
        'admin/properties' => ['admin', 'properties'],
        'admin/bookings' => ['admin', 'bookings'],
        'admin/payments' => ['admin', 'payments'],
        'admin/reviews' => ['admin', 'reviews'],
        'admin/settings' => ['admin', 'settings'],
        'admin/search' => ['admin', 'search'],
        'home' => ['user', 'home'],
        'about' => ['user', 'about'],
        'contact' => ['user', 'contact'],
        'contact/send' => ['user', 'send-contact'],
        'agents' => ['user', 'agents'],
        'properties' => ['user', 'grid-listing'],
        'pricing' => ['user', 'pricing'],
        'login' => ['user', 'login'],
        'register' => ['user', 'register'],
        'booking' => ['user', 'booking'],
        'payment' => ['user', 'payment'],
        'booking-confirmation' => ['user', 'booking-confirmation'],
        'my-bookings' => ['user', 'my-bookings'],
        'my-profile' => ['user', 'my-profile'],
        'wishlist' => ['user', 'wishlist'],
        'wishlist/toggle' => ['user', 'toggle-wishlist'],
        'booking/cancel' => ['user', 'cancel-booking'],
        'review/submit' => ['user', 'submit-review'],
        'chat' => ['user', 'chat'],
        'forgot-password' => ['user', 'forgot-password'],
        'reset-password' => ['user', 'reset-password'],
        'logout' => ['user', 'logout'],
        'host/dashboard' => ['host', 'dashboard'],
        'host/become-host' => ['host', 'become-host'],
        'host/submit' => ['host', 'submit'],
        'host/my-properties' => ['host', 'my-properties'],
        'host/edit-property' => ['host', 'edit-property'],
        'host/my-earnings' => ['host', 'my-earnings'],
        'host/my-bookings' => ['host', 'my-bookings'],
        'host/refund' => ['host', 'refund'],
        'host/my-guests' => ['host', 'my-guests'],
        'host/my-profile' => ['host', 'my-profile'],
        'host/remove-property' => ['host', 'remove-property'],
        'host/delete-image' => ['host', 'delete-image'],
        'host/set-primary' => ['host', 'set-primary'],
    ];

    if (!isset($map[$normalized])) {
        return null;
    }

    return ['module' => $map[$normalized][0], 'page' => $map[$normalized][1], 'params' => []];
}
