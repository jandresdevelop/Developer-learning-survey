<?php
declare(strict_types=1);

$errors = errors();
$errorMessage = getFlash('error');
$selectedTechnologies = array_map('strval', oldArray('technologies'));

require_once __DIR__ . '/partials/header.php';
?>

<header class="site-header">
  <div class="container">
    <div class="hero">
      <div class="hero-copy">
        <p class="eyebrow">Learning insights survey</p>
        <h1 id="title">Web Development Learning Survey</h1>
        <p id="description" class="hero-description">
          Thank you for participating. Your answers help identify learning
          goals, current progress, and the technologies developers are
          focusing on most.
        </p>
      </div>

      <aside class="hero-panel" aria-label="Survey highlights">
        <div class="hero-stat">
          <strong>5 min</strong>
          <span>Average completion time</span>
        </div>
        <div class="hero-stat">
          <strong>Beginner friendly</strong>
          <span>Structured and easy to complete</span>
        </div>
        <div class="hero-stat">
          <strong>Actionable insights</strong>
          <span>Useful for training and learning paths</span>
        </div>
      </aside>
    </div>
  </div>
</header>

<main id="main-content">
  <section class="section intro-section" aria-labelledby="intro-title">
    <div class="container">
      <div class="intro-grid">
        <article class="info-card">
          <h2 id="intro-title">Why this survey matters</h2>
          <p>
            Understanding how people learn web development helps improve
            educational resources, build stronger roadmaps, and design more
            useful training programs.
          </p>
        </article>

        <article class="info-card">
          <h2>What this form explores</h2>
          <p>
            This survey focuses on experience level, current technologies,
            learning goals, and the direction each learner wants to take in
            web development.
          </p>
        </article>
      </div>
    </div>
  </section>

  <section class="section form-section">
    <div class="container">
      <div class="form-card">
        <?php if ($errorMessage): ?>
          <div class="alert alert-error" role="alert">
            <?= e($errorMessage) ?>
          </div>
        <?php endif; ?>

        <form id="survey-form" action="<?= e(appUrl('submit.php')) ?>" method="POST" novalidate>
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />

          <div class="hp-field" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" />
          </div>

          <p class="required-note">
            Fields marked with <span class="required">*</span> are required.
          </p>

          <div class="form-section-group">
            <h2 class="form-section-title">Personal information</h2>

            <div class="form-grid">
              <div class="form-group">
                <label for="name">
                  Full name <span class="required">*</span>
                </label>
                <input
                  id="name"
                  name="name"
                  type="text"
                  value="<?= e(old('name')) ?>"
                  placeholder="Enter your full name"
                  autocomplete="name"
                  required
                  aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>"
                  aria-describedby="name-error"
                  class="<?= isset($errors['name']) ? 'input-error' : '' ?>"
                />
                <p class="field-error" id="name-error" aria-live="polite">
                  <?= e($errors['name'] ?? '') ?>
                </p>
              </div>

              <div class="form-group">
                <label for="email">
                  Email address <span class="required">*</span>
                </label>
                <input
                  id="email"
                  name="email"
                  type="email"
                  value="<?= e(old('email')) ?>"
                  placeholder="Enter your email address"
                  autocomplete="email"
                  required
                  aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                  aria-describedby="email-error"
                  class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                />
                <p class="field-error" id="email-error" aria-live="polite">
                  <?= e($errors['email'] ?? '') ?>
                </p>
              </div>
            </div>
          </div>

          <div class="form-section-group">
            <h2 class="form-section-title">Experience and level</h2>

            <div class="form-grid">
              <div class="form-group">
                <label for="experience">
                  Years of programming experience
                  <span class="required">*</span>
                </label>
                <input
                  id="experience"
                  name="experience"
                  type="number"
                  value="<?= e(old('experience')) ?>"
                  placeholder="Enter number of years"
                  min="0"
                  max="20"
                  required
                  aria-invalid="<?= isset($errors['experience']) ? 'true' : 'false' ?>"
                  aria-describedby="experience-hint experience-error"
                  class="<?= isset($errors['experience']) ? 'input-error' : '' ?>"
                />
                <p class="field-hint" id="experience-hint">Use a whole number between 0 and 20.</p>
                <p class="field-error" id="experience-error" aria-live="polite">
                  <?= e($errors['experience'] ?? '') ?>
                </p>
              </div>

              <div class="form-group">
                <label for="level">
                  Select your current level <span class="required">*</span>
                </label>
                <select
                  id="level"
                  name="level"
                  required
                  aria-invalid="<?= isset($errors['level']) ? 'true' : 'false' ?>"
                  aria-describedby="level-error"
                  class="<?= isset($errors['level']) ? 'input-error' : '' ?>"
                >
                  <option value="">Choose your level</option>
                  <option value="beginner" <?= old('level') === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                  <option value="intermediate" <?= old('level') === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                  <option value="advanced" <?= old('level') === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
                <p class="field-error" id="level-error" aria-live="polite">
                  <?= e($errors['level'] ?? '') ?>
                </p>
              </div>
            </div>
          </div>

          <div class="form-section-group">
            <fieldset class="option-group" aria-describedby="goal-error" <?= isset($errors['learning_goal_id']) ? 'aria-invalid="true"' : '' ?> >
              <legend>
                What is your primary goal in learning web development?
                <span class="required">*</span>
              </legend>

              <div class="choice-grid choice-grid-large">
                <?php foreach ($learningGoals as $goal): ?>
                  <label class="choice-card">
                    <input
                      type="radio"
                      name="learning_goal_id"
                      value="<?= e((string) $goal['id']) ?>"
                      <?= old('learning_goal_id') === (string) $goal['id'] ? 'checked' : '' ?>
                    />
                    <span><?= e($goal['name']) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>

              <p class="field-error" id="goal-error" aria-live="polite">
                <?= e($errors['learning_goal_id'] ?? '') ?>
              </p>
            </fieldset>
          </div>

          <div class="form-section-group">
            <fieldset class="option-group" aria-describedby="technologies-error" <?= isset($errors['technologies']) ? 'aria-invalid="true"' : '' ?> >
              <legend>
                Which technologies are you currently learning?
                <span class="required">*</span>
              </legend>

              <div class="choice-grid choice-grid-large">
                <?php foreach ($technologies as $technology): ?>
                  <label class="choice-card">
                    <input
                      type="checkbox"
                      name="technologies[]"
                      value="<?= e((string) $technology['id']) ?>"
                      <?= in_array((string) $technology['id'], $selectedTechnologies, true) ? 'checked' : '' ?>
                    />
                    <span><?= e($technology['name']) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>

              <p class="field-error" id="technologies-error" aria-live="polite">
                <?= e($errors['technologies'] ?? '') ?>
              </p>
            </fieldset>
          </div>

          <div class="form-section-group">
            <div class="form-group">
              <label for="comments">Additional comments</label>
              <textarea
                id="comments"
                name="comments"
                placeholder="Write your comments or suggestions here"
                aria-invalid="<?= isset($errors['comments']) ? 'true' : 'false' ?>"
                aria-describedby="comments-hint comments-error comments-counter"
                class="<?= isset($errors['comments']) ? 'input-error' : '' ?>"
                maxlength="2000"
              ><?= e(old('comments')) ?></textarea>
              <p class="field-hint" id="comments-hint">
                Optional. You can share blockers, interests, goals, or preferred learning resources.
              </p>
              <p class="field-hint" id="comments-counter">0 / 2000 characters</p>
              <p class="field-error" id="comments-error" aria-live="polite">
                <?= e($errors['comments'] ?? '') ?>
              </p>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" id="submit" class="btn btn-primary">
              <span class="btn-text">Submit survey</span>
            </button>

            <p class="form-note">
              Your responses help improve learning experiences and training resources.
            </p>
          </div>

          <p id="form-status" class="form-status" role="status" aria-live="polite"></p>
        </form>
      </div>
    </div>
  </section>
</main>

<?php
clearErrors();
clearOldInput();
require_once __DIR__ . '/partials/footer.php';
?>