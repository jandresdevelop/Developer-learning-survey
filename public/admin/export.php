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

    $rows = $repository->getResponsesForExport($filters);

    header('Content-Type: text/csv; charset=utf-8');
    $timestamp = date('Y-m-d_H-i-s');
    header('Content-Disposition: attachment; filename="survey_responses_' . $timestamp . '.csv"');

    $output = fopen('php://output', 'w');

    fputcsv($output, [
        'ID',
        'Full Name',
        'Email',
        'Experience Years',
        'Current Level',
        'Learning Goal',
        'Technologies',
        'Comments',
        'Created At',
    ]);

    foreach ($rows as $row) {
        fputcsv($output, [
            $row['id'],
            $row['full_name'],
            $row['email'],
            $row['experience_years'],
            $row['current_level'],
            $row['learning_goal'],
            $row['technologies'],
            $row['comments'],
            $row['created_at'],
        ]);
    }

    fclose($output);
    exit;
} catch (Throwable $e) {
    logError('Admin export error: ' . $e->getMessage());
    http_response_code(500);
    require_once dirname(__DIR__, 2) . '/app/views/errors/500.php';
}