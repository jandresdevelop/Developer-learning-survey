<?php
declare(strict_types=1);

$errors = errors();
$errorMessage = getFlash('error');

require_once __DIR__ . '/../partials/admin-header.php';
?>

<main id="main-content" class="admin-main">
  <section class="section">
    <div class="container">
      <div class="admin-login-card">
        <h1>Admin Login</h1>

        <?php if ($errorMessage): ?>
          <div class="alert alert-error" role="alert">
            <?= e($errorMessage) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="<?= e(appUrl('admin/login.php')) ?>" novalidate>
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />

          <div class="form-group">
            <label for="email">Email address</label>
            <input
              id="email"
              name="email"
              type="email"
              value="<?= e(old('email')) ?>"
              autocomplete="email"
              aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
              aria-describedby="email-error"
              class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
            />
            <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input
              id="password"
              name="password"
              type="password"
              autocomplete="current-password"
              aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>"
              aria-describedby="password-error"
              class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
            />
            <p class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></p>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Log in</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?php
clearErrors();
clearOldInput();
require_once __DIR__ . '/../partials/admin-footer.php';
?>