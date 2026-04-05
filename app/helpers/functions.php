<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

function normalizeSpaces(string $value): string
{
    return preg_replace('/\s+/', ' ', trim($value)) ?? trim($value);
}

function appUrl(string $path = ''): string
{
    $base = rtrim($_ENV['APP_URL'] ?? '', '/');

    if ($path === '') {
        return $base;
    }

    return $base . '/' . ltrim($path, '/');
}

function logError(string $message, array $context = []): void
{
    $logDir = dirname(__DIR__, 2) . '/storage/logs';
    $logFile = $logDir . '/app.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }

    $date = date('Y-m-d H:i:s');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'CLI';
    $uri = $_SERVER['REQUEST_URI'] ?? 'N/A';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'N/A';

    $contextString = $context !== [] ? ' | Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';

    $entry = "[{$date}] [{$method}] [{$uri}] [IP: {$ip}] {$message}{$contextString}" . PHP_EOL;

    error_log($entry, 3, $logFile);
}