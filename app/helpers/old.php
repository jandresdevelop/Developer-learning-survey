<?php

declare(strict_types=1);

function withOldInput(array $input): void
{
    $_SESSION['old'] = $input;
}

function old(string $key, string $default = ''): string
{
    return isset($_SESSION['old'][$key]) ? (string) $_SESSION['old'][$key] : $default;
}

function oldArray(string $key): array
{
    return isset($_SESSION['old'][$key]) && is_array($_SESSION['old'][$key])
        ? $_SESSION['old'][$key]
        : [];
}

function clearOldInput(): void
{
    unset($_SESSION['old']);
}

function withErrors(array $errors): void
{
    $_SESSION['errors'] = $errors;
}

function errors(): array
{
    return $_SESSION['errors'] ?? [];
}

function clearErrors(): void
{
    unset($_SESSION['errors']);
}