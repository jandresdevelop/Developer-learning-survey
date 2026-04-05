<?php

declare(strict_types=1);

final class SurveyRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function getLearningGoals(): array
    {
        $stmt = $this->pdo->query('SELECT id, name FROM learning_goals ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function getTechnologies(): array
    {
        $stmt = $this->pdo->query('SELECT id, name FROM technologies ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public function learningGoalExists(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM learning_goals WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function getExistingTechnologyIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("SELECT id FROM technologies WHERE id IN ($placeholders)");
        $stmt->execute($ids);

        return array_map('intval', array_column($stmt->fetchAll(), 'id'));
    }

    public function createSurveyResponse(array $data): int
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO survey_responses (
                    full_name,
                    email,
                    experience_years,
                    current_level,
                    learning_goal_id,
                    comments
                ) VALUES (
                    :full_name,
                    :email,
                    :experience_years,
                    :current_level,
                    :learning_goal_id,
                    :comments
                )'
            );

            $stmt->execute([
                ':full_name' => $data['full_name'],
                ':email' => $data['email'],
                ':experience_years' => $data['experience_years'],
                ':current_level' => $data['current_level'],
                ':learning_goal_id' => $data['learning_goal_id'],
                ':comments' => $data['comments'] !== '' ? $data['comments'] : null,
            ]);

            $responseId = (int) $this->pdo->lastInsertId();

            $techStmt = $this->pdo->prepare(
                'INSERT INTO response_technologies (response_id, technology_id)
                 VALUES (:response_id, :technology_id)'
            );

            foreach ($data['technology_ids'] as $technologyId) {
                $techStmt->execute([
                    ':response_id' => $responseId,
                    ':technology_id' => $technologyId,
                ]);
            }

            $this->pdo->commit();

            return $responseId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function getDashboardMetrics(): array
    {
    $totalResponses = (int) $this->pdo
        ->query('SELECT COUNT(*) FROM survey_responses')
        ->fetchColumn();

    $responsesLast30Days = (int) $this->pdo
        ->query(
            'SELECT COUNT(*)
             FROM survey_responses
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)'
        )
        ->fetchColumn();

    $averageExperience = (float) $this->pdo
        ->query('SELECT COALESCE(AVG(experience_years), 0) FROM survey_responses')
        ->fetchColumn();

    $responsesByLevel = $this->pdo->query(
        'SELECT current_level, COUNT(*) AS total
         FROM survey_responses
         GROUP BY current_level
         ORDER BY total DESC'
    )->fetchAll();

    $topGoals = $this->pdo->query(
        'SELECT lg.name, COUNT(sr.id) AS total
         FROM survey_responses sr
         INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
         GROUP BY lg.id, lg.name
         ORDER BY total DESC
         LIMIT 5'
    )->fetchAll();

    $topTechnologies = $this->pdo->query(
        'SELECT t.name, COUNT(rt.response_id) AS total
         FROM response_technologies rt
         INNER JOIN technologies t ON t.id = rt.technology_id
         GROUP BY t.id, t.name
         ORDER BY total DESC
         LIMIT 8'
    )->fetchAll();

    $mostSelectedGoal = $this->pdo->query(
        'SELECT lg.name, COUNT(sr.id) AS total
         FROM survey_responses sr
         INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
         GROUP BY lg.id, lg.name
         ORDER BY total DESC
         LIMIT 1'
    )->fetch();

    $mostSelectedTechnology = $this->pdo->query(
        'SELECT t.name, COUNT(rt.response_id) AS total
         FROM response_technologies rt
         INNER JOIN technologies t ON t.id = rt.technology_id
         GROUP BY t.id, t.name
         ORDER BY total DESC
         LIMIT 1'
    )->fetch();

    $uniqueTechnologiesSelected = (int) $this->pdo
        ->query('SELECT COUNT(DISTINCT technology_id) FROM response_technologies')
        ->fetchColumn();

    $recentResponses = $this->pdo->query(
        'SELECT
            sr.id,
            sr.full_name,
            sr.email,
            sr.current_level,
            sr.created_at,
            lg.name AS learning_goal
         FROM survey_responses sr
         INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
         ORDER BY sr.created_at DESC
         LIMIT 5'
    )->fetchAll();

    return [
        'totalResponses' => $totalResponses,
        'responsesLast30Days' => $responsesLast30Days,
        'averageExperience' => round($averageExperience, 1),
        'responsesByLevel' => $responsesByLevel,
        'topGoals' => $topGoals,
        'topTechnologies' => $topTechnologies,
        'mostSelectedGoal' => $mostSelectedGoal ?: null,
        'mostSelectedTechnology' => $mostSelectedTechnology ?: null,
        'uniqueTechnologiesSelected' => $uniqueTechnologiesSelected,
        'recentResponses' => $recentResponses,
    ];
    }

    public function getResponses(array $filters, int $limit, int $offset): array
    {
    $conditions = [];
    $params = [];

    $search = normalizeSpaces((string) ($filters['search'] ?? ''));

    if ($search !== '') {
        $conditions[] = '(sr.full_name LIKE :search_name OR sr.email LIKE :search_email)';
        $params[':search_name'] = '%' . $search . '%';
        $params[':search_email'] = '%' . $search . '%';
    }

    if (!empty($filters['level'])) {
        $conditions[] = 'sr.current_level = :level';
        $params[':level'] = $filters['level'];
    }

    if (!empty($filters['goal'])) {
        $conditions[] = 'sr.learning_goal_id = :goal';
        $params[':goal'] = (int) $filters['goal'];
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $sql = "
        SELECT
            sr.id,
            sr.full_name,
            sr.email,
            sr.experience_years,
            sr.current_level,
            sr.created_at,
            lg.name AS learning_goal
        FROM survey_responses sr
        INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
        $where
        ORDER BY sr.created_at DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $this->pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
    }

    public function countResponses(array $filters): int
    {
    $conditions = [];
    $params = [];

    $search = normalizeSpaces((string) ($filters['search'] ?? ''));

    if ($search !== '') {
        $conditions[] = '(sr.full_name LIKE :search_name OR sr.email LIKE :search_email)';
        $params[':search_name'] = '%' . $search . '%';
        $params[':search_email'] = '%' . $search . '%';
    }

    if (!empty($filters['level'])) {
        $conditions[] = 'sr.current_level = :level';
        $params[':level'] = $filters['level'];
    }

    if (!empty($filters['goal'])) {
        $conditions[] = 'sr.learning_goal_id = :goal';
        $params[':goal'] = (int) $filters['goal'];
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $sql = "
        SELECT COUNT(*)
        FROM survey_responses sr
        $where
    ";

    $stmt = $this->pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();

    return (int) $stmt->fetchColumn();
    }

    public function getResponseById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                sr.id,
                sr.full_name,
                sr.email,
                sr.experience_years,
                sr.current_level,
                sr.comments,
                sr.created_at,
                lg.name AS learning_goal
             FROM survey_responses sr
             INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
             WHERE sr.id = :id
             LIMIT 1'
        );

        $stmt->execute([':id' => $id]);
        $response = $stmt->fetch();

        if (!$response) {
            return null;
        }

        $techStmt = $this->pdo->prepare(
            'SELECT t.name
             FROM response_technologies rt
             INNER JOIN technologies t ON t.id = rt.technology_id
             WHERE rt.response_id = :response_id
             ORDER BY t.name ASC'
        );

        $techStmt->execute([':response_id' => $id]);
        $response['technologies'] = array_column($techStmt->fetchAll(), 'name');

        return $response;
    }

    public function getResponsesForExport(array $filters): array
    {
    $conditions = [];
    $params = [];

    $search = normalizeSpaces((string) ($filters['search'] ?? ''));

    if ($search !== '') {
        $conditions[] = '(sr.full_name LIKE :search_name OR sr.email LIKE :search_email)';
        $params[':search_name'] = '%' . $search . '%';
        $params[':search_email'] = '%' . $search . '%';
    }

    if (!empty($filters['level'])) {
        $conditions[] = 'sr.current_level = :level';
        $params[':level'] = $filters['level'];
    }

    if (!empty($filters['goal'])) {
        $conditions[] = 'sr.learning_goal_id = :goal';
        $params[':goal'] = (int) $filters['goal'];
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $stmt = $this->pdo->prepare(
        "SELECT
            sr.id,
            sr.full_name,
            sr.email,
            sr.experience_years,
            sr.current_level,
            lg.name AS learning_goal,
            sr.comments,
            sr.created_at
         FROM survey_responses sr
         INNER JOIN learning_goals lg ON lg.id = sr.learning_goal_id
         $where
         ORDER BY sr.created_at DESC"
    );

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    $rows = $stmt->fetchAll();

    $techStmt = $this->pdo->prepare(
        'SELECT GROUP_CONCAT(t.name ORDER BY t.name SEPARATOR ", ")
         FROM response_technologies rt
         INNER JOIN technologies t ON t.id = rt.technology_id
         WHERE rt.response_id = :response_id'
    );

    foreach ($rows as &$row) {
        $techStmt->execute([':response_id' => $row['id']]);
        $row['technologies'] = (string) $techStmt->fetchColumn();
    }

    return $rows;
    }
}