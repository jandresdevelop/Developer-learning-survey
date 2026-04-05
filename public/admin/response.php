<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/repositories/SurveyRepository.php';

requireAdminAuth();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(404);
    require_once dirname(__DIR__, 2) . '/app/views/errors/404.php';
    exit;
}

try {
    $repository = new SurveyRepository(db());
    $response = $repository->getResponseById($id);

    if (!$response) {
        http_response_code(404);
        require_once dirname(__DIR__, 2) . '/app/views/errors/404.php';
        exit;
    }

    require_once dirname(__DIR__, 2) . '/app/views/admin/response-detail.php';
} catch (Throwable $e) {
    logError('Admin response detail error: ' . $e->getMessage());
    http_response_code(500);
    require_once dirname(__DIR__, 2) . '/app/views/errors/500.php';
}
