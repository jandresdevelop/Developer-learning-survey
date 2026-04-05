<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    flash('error', 'Invalid logout request. Please try again.');
    redirect(appUrl('admin/dashboard.php'));
}

logoutAdmin();
regenerateCsrfToken();

redirect(appUrl('admin/login.php'));