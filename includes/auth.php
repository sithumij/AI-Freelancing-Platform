<?php
require_once __DIR__ . '/session.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_role']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to view that page.');
        header('Location: ' . app_url('auth/login.php'));
        exit;
    }
}

function require_role(string $role): void
{
    require_login();

    if ($_SESSION['user_role'] !== $role) {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
}
