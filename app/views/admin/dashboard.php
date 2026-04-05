<?php
declare(strict_types=1);

require_once __DIR__ . '/../partials/admin-header.php';

$totalResponses = max(1, (int) $metrics['totalResponses']);

$topTechnologyMax = !empty($metrics['topTechnologies'])
    ? max(array_map(static fn(array $item): int => (int) $item['total'], $metrics['topTechnologies']))
    : 1;

$topGoalsMax = !empty($metrics['topGoals'])
    ? max(array_map(static fn(array $item): int => (int) $item['total'], $metrics['topGoals']))
    : 1;

$responsesByLevelMax = !empty($metrics['responsesByLevel'])
    ? max(array_map(static fn(array $item): int => (int) $item['total'], $metrics['responsesByLevel']))
    : 1;
?>

<main id="main-content" class="admin-main">
  <section class="section">
    <div class="container">
      <div class="admin-page-header">
        <h1>Dashboard</h1>
        <p>Overview of survey activity, developer learning goals, and technology trends.</p>
      </div>

      <div class="metrics-grid metrics-grid-premium">
        <article class="metric-card premium-metric-card">
          <h2>Total responses</h2>
          <p class="metric-value"><?= e((string) $metrics['totalResponses']) ?></p>
          <p class="metric-meta">All survey submissions stored in the system.</p>
        </article>

        <article class="metric-card premium-metric-card">
          <h2>Last 30 days</h2>
          <p class="metric-value"><?= e((string) $metrics['responsesLast30Days']) ?></p>
          <p class="metric-meta">Recent submissions collected this month.</p>
        </article>

        <article class="metric-card premium-metric-card">
          <h2>Average experience</h2>
          <p class="metric-value"><?= e((string) $metrics['averageExperience']) ?></p>
          <p class="metric-meta">Average years of programming experience.</p>
        </article>

        <article class="metric-card premium-metric-card">
          <h2>Unique technologies</h2>
          <p class="metric-value"><?= e((string) $metrics['uniqueTechnologiesSelected']) ?></p>
          <p class="metric-meta">Distinct technologies selected by learners.</p>
        </article>
      </div>

      <div class="metrics-grid metrics-grid-secondary">
        <article class="metric-card info-metric-card">
          <h2>Most selected goal</h2>
          <p class="metric-highlight">
            <?= e($metrics['mostSelectedGoal']['name'] ?? 'No data available') ?>
          </p>
          <p class="metric-meta">
            <?= isset($metrics['mostSelectedGoal']['total']) ? e((string) $metrics['mostSelectedGoal']['total']) . ' selections' : 'No submissions yet' ?>
          </p>
        </article>

        <article class="metric-card info-metric-card">
          <h2>Most selected technology</h2>
          <p class="metric-highlight">
            <?= e($metrics['mostSelectedTechnology']['name'] ?? 'No data available') ?>
          </p>
          <p class="metric-meta">
            <?= isset($metrics['mostSelectedTechnology']['total']) ? e((string) $metrics['mostSelectedTechnology']['total']) . ' selections' : 'No submissions yet' ?>
          </p>
        </article>
      </div>

      <div class="admin-grid dashboard-grid">
        <section class="admin-card">
          <div class="card-heading">
            <h2>Responses by level</h2>
            <p>Distribution of learners across declared experience levels.</p>
          </div>

          <?php if ($metrics['responsesByLevel'] !== []): ?>
            <div class="bar-list">
              <?php foreach ($metrics['responsesByLevel'] as $item): ?>
                <?php
                  $value = (int) $item['total'];
                  $width = $responsesByLevelMax > 0 ? ($value / $responsesByLevelMax) * 100 : 0;
                  $level = (string) $item['current_level'];
                ?>
                <div class="bar-item">
                  <div class="bar-item-header">
                    <span class="bar-label"><?= e(ucfirst($level)) ?></span>
                    <span class="bar-value"><?= e((string) $value) ?></span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill level-bar-<?= e($level) ?>" style="width: <?= e((string) round($width, 2)) ?>%"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="empty-state-text">No level data available yet.</p>
          <?php endif; ?>
        </section>

        <section class="admin-card">
          <div class="card-heading">
            <h2>Top technologies</h2>
            <p>Technologies most frequently selected across submissions.</p>
          </div>

          <?php if ($metrics['topTechnologies'] !== []): ?>
            <div class="bar-list">
              <?php foreach ($metrics['topTechnologies'] as $item): ?>
                <?php
                  $value = (int) $item['total'];
                  $width = $topTechnologyMax > 0 ? ($value / $topTechnologyMax) * 100 : 0;
                ?>
                <div class="bar-item">
                  <div class="bar-item-header">
                    <span class="bar-label"><?= e($item['name']) ?></span>
                    <span class="bar-value"><?= e((string) $value) ?></span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill tech-bar" style="width: <?= e((string) round($width, 2)) ?>%"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="empty-state-text">No technology data available yet.</p>
          <?php endif; ?>
        </section>

        <section class="admin-card">
          <div class="card-heading">
            <h2>Top learning goals</h2>
            <p>Most common motivations behind learning web development.</p>
          </div>

          <?php if ($metrics['topGoals'] !== []): ?>
            <div class="bar-list">
              <?php foreach ($metrics['topGoals'] as $item): ?>
                <?php
                  $value = (int) $item['total'];
                  $width = $topGoalsMax > 0 ? ($value / $topGoalsMax) * 100 : 0;
                ?>
                <div class="bar-item">
                  <div class="bar-item-header">
                    <span class="bar-label"><?= e($item['name']) ?></span>
                    <span class="bar-value"><?= e((string) $value) ?></span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill goal-bar" style="width: <?= e((string) round($width, 2)) ?>%"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="empty-state-text">No goal data available yet.</p>
          <?php endif; ?>
        </section>

        <section class="admin-card">
          <div class="card-heading">
            <h2>Recent responses</h2>
            <p>Latest survey submissions received by the application.</p>
          </div>

          <?php if ($metrics['recentResponses'] !== []): ?>
            <div class="table-wrap">
              <table class="admin-table">
                <caption class="sr-only">Most recent survey responses</caption>
                <thead>
                  <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Level</th>
                    <th scope="col">Goal</th>
                    <th scope="col">Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($metrics['recentResponses'] as $item): ?>
                    <tr>
                      <td>
                        <a href="<?= e(appUrl('admin/response.php?id=' . $item['id'])) ?>">
                          <?= e($item['full_name']) ?>
                        </a>
                      </td>
                      <td>
                        <span class="level-badge level-badge-<?= e($item['current_level']) ?>">
                          <?= e(ucfirst($item['current_level'])) ?>
                        </span>
                      </td>
                      <td><?= e($item['learning_goal']) ?></td>
                      <td><?= e($item['created_at']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="empty-state-text">No recent responses available yet.</p>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../partials/admin-footer.php'; ?>