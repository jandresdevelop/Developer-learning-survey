<?php
declare(strict_types=1);

require_once __DIR__ . '/../partials/header.php';
?>

<main id="main-content" class="error-page">
  <section class="section">
    <div class="container">
      <div class="error-card">
        <p class="eyebrow">404 error</p>
        <h1>Page not found</h1>
        <p class="error-text">
          The page you are looking for does not exist or may have been moved.
        </p>
        <div class="thank-you-actions">
          <a href="<?= e(appUrl('index.php')) ?>" class="btn btn-primary">Back to home</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>