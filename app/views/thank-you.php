<?php
declare(strict_types=1);

require_once __DIR__ . '/partials/header.php';
?>

<main id="main-content" class="thank-you-page">
  <section class="section">
    <div class="container">
      <div class="thank-you-card">
        <p class="eyebrow">Submission complete</p>
        <h1>Thank you for your response</h1>
        <p class="thank-you-text">
          Your survey was submitted successfully. Your feedback helps improve
          developer learning experiences, roadmaps, and educational resources.
        </p>

        <div class="thank-you-actions">
          <a href="<?= e(appUrl('index.php')) ?>" class="btn btn-primary">
            Submit another response
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/partials/footer.php'; ?>