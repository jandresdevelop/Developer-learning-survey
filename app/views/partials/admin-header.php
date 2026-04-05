<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Panel | Developer Learning Survey</title>
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" href="<?= e(appUrl('assets/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="stylesheet" href="<?= e(appUrl('assets/css/styles.css')) ?>" />
    <script src="<?= e(appUrl('assets/js/admin.js')) ?>" defer></script>
  </head>
  <body class="admin-body">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <?php $currentAdmin = adminUser(); ?>

    <header class="admin-topbar">
      <div class="container admin-topbar-content">
        <a href="<?= e(appUrl('admin/dashboard.php')) ?>" class="admin-brand">
          Survey Admin
        </a>

        <div class="admin-topbar-right">
          <nav class="admin-nav" aria-label="Admin navigation">
            <a href="<?= e(appUrl('admin/dashboard.php')) ?>">Dashboard</a>
            <a href="<?= e(appUrl('admin/responses.php')) ?>">Responses</a>
            <a href="<?= e(appUrl('admin/export.php')) ?>">Export CSV</a>
          </nav>

          <?php if ($currentAdmin): ?>
            <div class="admin-user-panel">
              <p class="admin-user-meta">
                Signed in as
                <strong><?= e($currentAdmin['name']) ?></strong>
              </p>

              <form method="POST" action="<?= e(appUrl('admin/logout.php')) ?>" class="admin-logout-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />
                <button type="submit" class="btn btn-secondary admin-logout-btn">
                  Logout
                </button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </header>