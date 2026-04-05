<?php

declare(strict_types=1);

function adminSessionKey(): string
{
    return $_ENV['ADMIN_SESSION_KEY'] ?? 'admin_user_id';
}

function adminSessionDataKey(): string
{
    return 'admin_user';
}

function loginAdmin(array $admin): void
{
    session_regenerate_id(true);

    $_SESSION[adminSessionKey()] = (int) $admin['id'];
    $_SESSION[adminSessionDataKey()] = [
        'id' => (int) $admin['id'],
        'name' => (string) $admin['name'],
        'email' => (string) $admin['email'],
    ];
}

function logoutAdmin(): void
{
    unset($_SESSION[adminSessionKey()], $_SESSION[adminSessionDataKey()]);
    session_regenerate_id(true);
}

function isAdminAuthenticated(): bool
{
    return isset($_SESSION[adminSessionKey()], $_SESSION[adminSessionDataKey()])
        && is_int($_SESSION[adminSessionKey()])
        && is_array($_SESSION[adminSessionDataKey()]);
}

function adminId(): ?int
{
    return isAdminAuthenticated() ? $_SESSION[adminSessionKey()] : null;
}

function adminUser(): ?array
{
    return isAdminAuthenticated() ? $_SESSION[adminSessionDataKey()] : null;
}

function requireAdminAuth(): void
{
    if (!isAdminAuthenticated()) {
        flash('error', 'Please log in to access the admin panel.');
        redirect(appUrl('admin/login.php'));
    }
}