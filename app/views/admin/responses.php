<?php
declare(strict_types=1);

require_once __DIR__ . '/../partials/admin-header.php';

$hasActiveFilters = $filters['search'] !== '' || $filters['level'] !== '' || $filters['goal'] !== '';
$exportUrl = appUrl('admin/export.php?' . http_build_query($filters));
$clearFiltersUrl = appUrl('admin/responses.php');
?>

<main id="main-content" class="admin-main">
  <section class="section">
    <div class="container">
      <div class="admin-page-header admin-page-header-row">
        <div>
          <h1>Responses</h1>
          <p>Browse, search and filter submitted survey responses.</p>
        </div>

        <div class="admin-page-actions">
          <a href="<?= e($exportUrl) ?>" class="btn btn-secondary">Export current results</a>
        </div>
      </div>

      <div class="admin-card filters-card">
        <form method="GET" class="admin-filters" aria-label="Filter survey responses">
          <div class="form-group">
            <label for="search">Search</label>
            <input
              id="search"
              name="search"
              type="text"
              value="<?= e($filters['search']) ?>"
              placeholder="Search by full name or email"
            />
          </div>

          <div class="form-group">
            <label for="level">Level</label>
            <select id="level" name="level">
              <option value="">All levels</option>
              <option value="beginner" <?= $filters['level'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
              <option value="intermediate" <?= $filters['level'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
              <option value="advanced" <?= $filters['level'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>
          </div>

          <div class="form-group">
            <label for="goal">Learning goal</label>
            <select id="goal" name="goal">
              <option value="">All goals</option>
              <?php foreach ($learningGoals as $goal): ?>
                <option value="<?= e((string) $goal['id']) ?>" <?= $filters['goal'] === (string) $goal['id'] ? 'selected' : '' ?>>
                  <?= e($goal['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-actions filter-actions">
            <button type="submit" class="btn btn-primary">Apply filters</button>

            <?php if ($hasActiveFilters): ?>
              <a href="<?= e($clearFiltersUrl) ?>" class="btn btn-secondary">Clear filters</a>
            <?php endif; ?>
          </div>
        </form>

        <?php if ($hasActiveFilters): ?>
          <div class="active-filters" aria-label="Active filters">
            <?php if ($filters['search'] !== ''): ?>
              <span class="filter-chip">Search: <?= e($filters['search']) ?></span>
            <?php endif; ?>

            <?php if ($filters['level'] !== ''): ?>
              <span class="filter-chip">Level: <?= e(ucfirst($filters['level'])) ?></span>
            <?php endif; ?>

            <?php if ($filters['goal'] !== ''): ?>
              <?php
                $selectedGoalName = '';
                foreach ($learningGoals as $goal) {
                    if ((string) $goal['id'] === $filters['goal']) {
                        $selectedGoalName = (string) $goal['name'];
                        break;
                    }
                }
              ?>
              <span class="filter-chip">Goal: <?= e($selectedGoalName) ?></span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="admin-card">
        <div class="responses-summary">
          <p>
            Showing
            <strong><?= e((string) count($responses)) ?></strong>
            of
            <strong><?= e((string) $totalResponses) ?></strong>
            response(s)
          </p>
        </div>

        <?php if ($responses !== []): ?>
          <div class="table-wrap">
            <table class="admin-table">
              <caption class="sr-only">Filtered survey responses</caption>
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">Name</th>
                  <th scope="col">Email</th>
                  <th scope="col">Experience</th>
                  <th scope="col">Level</th>
                  <th scope="col">Goal</th>
                  <th scope="col">Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($responses as $response): ?>
                  <tr>
                    <td><?= e((string) $response['id']) ?></td>
                    <td>
                      <a href="<?= e(appUrl('admin/response.php?id=' . $response['id'])) ?>">
                        <?= e($response['full_name']) ?>
                      </a>
                    </td>
                    <td><?= e($response['email']) ?></td>
                    <td><?= e((string) $response['experience_years']) ?> yrs</td>
                    <td>
                      <span class="level-badge level-badge-<?= e($response['current_level']) ?>">
                        <?= e(ucfirst($response['current_level'])) ?>
                      </span>
                    </td>
                    <td><?= e($response['learning_goal']) ?></td>
                    <td><?= e($response['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Responses pagination">
              <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                <a
                  href="<?= e(appUrl('admin/responses.php?' . http_build_query(array_merge($filters, ['page' => $page])))) ?>"
                  class="<?= $currentPage === $page ? 'active' : '' ?>"
                  aria-current="<?= $currentPage === $page ? 'page' : 'false' ?>"
                >
                  <?= e((string) $page) ?>
                </a>
              <?php endfor; ?>
            </nav>
          <?php endif; ?>
        <?php else: ?>
          <div class="empty-state-box" role="status" aria-live="polite">
            <h2>No responses found</h2>
            <p>No survey responses match the filters you selected.</p>

            <?php if ($hasActiveFilters): ?>
              <a href="<?= e($clearFiltersUrl) ?>" class="btn btn-secondary">Clear filters</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../partials/admin-footer.php'; ?>