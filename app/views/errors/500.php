<?php
declare(strict_types=1);

require_once __DIR__ . '/../partials/header.php';
?>

<main id="main-content" class="error-page">
  <section class="section">
    <div class="container">
      <div class="error-card">
        <p class="eyebrow">500 error</p>
        <h1>Something went wrong</h1>
        <p class="error-text">
          An unexpected error occurred while processing your request. Please try again later.
        </p>
        <div class="thank-you-actions">
          <a href="<?= e(appUrl('index.php')) ?>" class="btn btn-primary">Back to home</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>