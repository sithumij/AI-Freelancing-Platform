
<?php

require_once __DIR__ . '/session.php';

function is_logged_in(): bool
{
    $userId = $_SESSION['user_id'] ?? $_SESSION['UserID'] ?? null;
    $userRole = $_SESSION['user_role'] ?? $_SESSION['UserRole'] ?? null;

    return !empty($userId) && !empty($userRole);
}

function require_login(): void
{
    if (!is_logged_in()) {
        if (function_exists('set_flash')) {
            set_flash('error', 'Please log in to view that page.');
        }

        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
}

function require_role(string $role): void
{
    require_login();

    $userRole = $_SESSION['user_role'] ?? $_SESSION['UserRole'] ?? '';

    if (strtolower($userRole) !== strtolower($role)) {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
}
