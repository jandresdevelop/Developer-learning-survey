<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/repositories/SurveyRepository.php';

requireAdminAuth();

try {
    $repository = new SurveyRepository(db());

    $filters = [
    'search' => normalizeSpaces((string) ($_GET['search'] ?? '')),
    'level' => trim((string) ($_GET['level'] ?? '')),
    'goal' => trim((string) ($_GET['goal'] ?? '')),
    ];

    $perPage = 10;
    $currentPage = max(1, (int) ($_GET['page'] ?? 1));
    $offset = ($currentPage - 1) * $perPage;

    $responses = $repository->getResponses($filters, $perPage, $offset);
    $totalResponses = $repository->countResponses($filters);
    $totalPages = (int) ceil($totalResponses / $perPage);
    $learningGoals = $repository->getLearningGoals();

    require_once dirname(__DIR__, 2) . '/app/views/admin/responses.php';
} catch (Throwable $e) {
    logError('Admin responses error: ' . $e->getMessage());
    http_response_code(500);
    require_once dirname(__DIR__, 2) . '/app/views/errors/500.php';
}