<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/repositories/SurveyRepository.php';

requireAdminAuth();

try {
    $repository = new SurveyRepository(db());
    $metrics = $repository->getDashboardMetrics();

    require_once dirname(__DIR__, 2) . '/app/views/admin/dashboard.php';
} catch (Throwable $e) {
    logError('Admin dashboard error: ' . $e->getMessage());
    http_response_code(500);
    require_once dirname(__DIR__, 2) . '/app/views/errors/500.php';
}