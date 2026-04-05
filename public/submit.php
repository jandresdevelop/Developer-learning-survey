<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/repositories/SurveyRepository.php';
require_once dirname(__DIR__) . '/app/validation/SurveyValidator.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    flash('error', 'Your session expired or the request is invalid. Please try again.');
    redirect(appUrl('index.php'));
}

if (!empty($_POST['website'] ?? '')) {
    flash('error', 'Invalid submission detected.');
    redirect(appUrl('index.php'));
}

$lastSubmission = $_SESSION['last_submission_at'] ?? 0;
$currentTime = time();

if (($currentTime - (int) $lastSubmission) < 5) {
    flash('error', 'Please wait a few seconds before submitting again.');
    withOldInput($_POST);
    redirect(appUrl('index.php'));
}

try {
    $repository = new SurveyRepository(db());
    $validator = new SurveyValidator($repository);

    withOldInput($_POST);

    $errors = $validator->validate($_POST);

    if ($errors !== []) {
        withErrors($errors);
        flash('error', 'Please review the highlighted fields and try again.');
        redirect(appUrl('index.php'));
    }

    $data = $validator->sanitize($_POST);
    $repository->createSurveyResponse($data);

    $_SESSION['last_submission_at'] = $currentTime;
    clearErrors();
    clearOldInput();
    regenerateCsrfToken();

    redirect(appUrl('thank-you.php'));
} catch (Throwable $e) {
    logError('Submit error: ' . $e->getMessage());
    flash('error', 'An unexpected error occurred while submitting the survey.');
    withOldInput($_POST);
    redirect(appUrl('index.php'));
}