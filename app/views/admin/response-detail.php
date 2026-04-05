<?php
declare(strict_types=1);

require_once __DIR__ . '/../partials/admin-header.php';
?>

<main id="main-content" class="admin-main">
  <section class="section">
    <div class="container">
      <div class="admin-page-header admin-page-header-row">
        <div>
          <h1>Response #<?= e((string) $response['id']) ?></h1>
          <p>Detailed view of an individual survey submission.</p>
        </div>

        <div class="admin-page-actions">
          <a href="<?= e(appUrl('admin/responses.php')) ?>" class="btn btn-secondary">
            Back to responses
          </a>
        </div>
      </div>

      <div class="admin-card response-detail-card">
        <dl class="detail-grid">
          <div class="detail-item">
            <dt>Full name</dt>
            <dd><?= e($response['full_name']) ?></dd>
          </div>

          <div class="detail-item">
            <dt>Email</dt>
            <dd><?= e($response['email']) ?></dd>
          </div>

          <div class="detail-item">
            <dt>Experience</dt>
            <dd><?= e((string) $response['experience_years']) ?> years</dd>
          </div>

          <div class="detail-item">
            <dt>Level</dt>
            <dd>
              <span class="level-badge level-badge-<?= e($response['current_level']) ?>">
                <?= e(ucfirst($response['current_level'])) ?>
              </span>
            </dd>
          </div>

          <div class="detail-item">
            <dt>Primary goal</dt>
            <dd><?= e($response['learning_goal']) ?></dd>
          </div>

          <div class="detail-item">
            <dt>Submitted at</dt>
            <dd><?= e($response['created_at']) ?></dd>
          </div>

          <div class="detail-item detail-full">
            <dt>Technologies</dt>
            <dd>
              <?php if (!empty($response['technologies'])): ?>
                <div class="chip-list">
                  <?php foreach ($response['technologies'] as $technology): ?>
                    <span class="chip"><?= e($technology) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="muted-text">No technologies selected.</p>
              <?php endif; ?>
            </dd>
          </div>

          <div class="detail-item detail-full">
            <dt>Comments</dt>
            <dd class="comment-box">
              <?= e($response['comments'] ?: 'No comments provided.') ?>
            </dd>
          </div>
        </dl>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../partials/admin-footer.php'; ?>