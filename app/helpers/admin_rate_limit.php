<?php

declare(strict_types=1);

function adminLoginAttemptsKey(): string
{
    return 'admin_login_attempts';
}

function adminLoginLockoutKey(): string
{
    return 'admin_login_lockout_until';
}

function getAdminLoginAttempts(): int
{
    return (int) ($_SESSION[adminLoginAttemptsKey()] ?? 0);
}

function incrementAdminLoginAttempts(): void
{
    $_SESSION[adminLoginAttemptsKey()] = getAdminLoginAttempts() + 1;
}

function resetAdminLoginAttempts(): void
{
    unset($_SESSION[adminLoginAttemptsKey()], $_SESSION[adminLoginLockoutKey()]);
}

function setAdminLoginLockout(int $seconds = 300): void
{
    $_SESSION[adminLoginLockoutKey()] = time() + $seconds;
}

function getAdminLoginLockoutRemaining(): int
{
    $lockoutUntil = (int) ($_SESSION[adminLoginLockoutKey()] ?? 0);
    $remaining = $lockoutUntil - time();

    return max(0, $remaining);
}

function isAdminLoginLocked(): bool
{
    return getAdminLoginLockoutRemaining() > 0;
}

function handleAdminLoginFailure(int $maxAttempts = 5, int $lockoutSeconds = 300): void
{
    incrementAdminLoginAttempts();

    if (getAdminLoginAttempts() >= $maxAttempts) {
        setAdminLoginLockout($lockoutSeconds);
    }
}

function adminLoginRateLimitMessage(): string
{
    $seconds = getAdminLoginLockoutRemaining();
    $minutes = (int) ceil($seconds / 60);

    if ($seconds <= 60) {
        return "Too many failed login attempts. Please try again in {$seconds} seconds.";
    }

    return "Too many failed login attempts. Please try again in {$minutes} minutes.";
}