<?php

declare(strict_types=1);

final class SurveyValidator
{
    private array $allowedLevels = ['beginner', 'intermediate', 'advanced'];

    public function __construct(private SurveyRepository $repository)
    {
    }

    public function validate(array $input): array
    {
        $errors = [];

        $fullName = normalizeSpaces($input['name'] ?? '');
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $experience = trim((string) ($input['experience'] ?? ''));
        $level = trim((string) ($input['level'] ?? ''));
        $learningGoalId = trim((string) ($input['learning_goal_id'] ?? ''));
        $comments = trim((string) ($input['comments'] ?? ''));
        $technologies = $input['technologies'] ?? [];

        if ($fullName === '') {
            $errors['name'] = 'Please enter your full name.';
        } elseif (mb_strlen($fullName) < 2) {
            $errors['name'] = 'Name must be at least 2 characters.';
        } elseif (mb_strlen($fullName) > 100) {
            $errors['name'] = 'Name must not exceed 100 characters.';
        }

        if ($email === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (mb_strlen($email) > 150) {
            $errors['email'] = 'Email must not exceed 150 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($experience === '') {
            $errors['experience'] = 'Please enter your years of experience.';
        } elseif (filter_var($experience, FILTER_VALIDATE_INT) === false) {
            $errors['experience'] = 'Experience must be a whole number.';
        } else {
            $experienceValue = (int) $experience;
            if ($experienceValue < 0 || $experienceValue > 20) {
                $errors['experience'] = 'Experience must be between 0 and 20.';
            }
        }

        if ($level === '') {
            $errors['level'] = 'Please select your current level.';
        } elseif (!in_array($level, $this->allowedLevels, true)) {
            $errors['level'] = 'Selected level is invalid.';
        }

        if ($learningGoalId === '') {
            $errors['learning_goal_id'] = 'Please select your primary learning goal.';
        } elseif (filter_var($learningGoalId, FILTER_VALIDATE_INT) === false) {
            $errors['learning_goal_id'] = 'Learning goal is invalid.';
        } elseif (!$this->repository->learningGoalExists((int) $learningGoalId)) {
            $errors['learning_goal_id'] = 'Selected learning goal does not exist.';
        }

        if (!is_array($technologies) || count($technologies) === 0) {
            $errors['technologies'] = 'Please select at least one technology.';
        } else {
            $technologyIds = array_values(array_unique(array_map('intval', $technologies)));
            $existingIds = $this->repository->getExistingTechnologyIds($technologyIds);

            sort($technologyIds);
            sort($existingIds);

            if ($technologyIds !== $existingIds) {
                $errors['technologies'] = 'One or more selected technologies are invalid.';
            }
        }

        if ($comments !== '' && mb_strlen($comments) > 2000) {
            $errors['comments'] = 'Comments must not exceed 2000 characters.';
        }

        return $errors;
    }

    public function sanitize(array $input): array
    {
        $technologyIds = array_values(array_unique(array_map('intval', $input['technologies'] ?? [])));

        return [
            'full_name' => normalizeSpaces((string) ($input['name'] ?? '')),
            'email' => strtolower(trim((string) ($input['email'] ?? ''))),
            'experience_years' => (int) ($input['experience'] ?? 0),
            'current_level' => trim((string) ($input['level'] ?? '')),
            'learning_goal_id' => (int) ($input['learning_goal_id'] ?? 0),
            'comments' => trim((string) ($input['comments'] ?? '')),
            'technology_ids' => $technologyIds,
        ];
    }
}