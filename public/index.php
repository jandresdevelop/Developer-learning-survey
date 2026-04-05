<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/repositories/SurveyRepository.php';
require_once dirname(__DIR__) . '/app/validation/SurveyValidator.php';

try {
    $repository = new SurveyRepository(db());

    $learningGoals = $repository->getLearningGoals();
    $technologies = $repository->getTechnologies();

    require_once dirname(__DIR__) . '/app/views/form.php';
} catch (Throwable $e) {
    logError('Index error: ' . $e->getMessage());
    http_response_code(500);
    require_once dirname(__DIR__) . '/app/views/errors/500.php';
}