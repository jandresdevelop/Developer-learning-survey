<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once dirname(__DIR__, 2) . '/app/repositories/AdminRepository.php';
require_once dirname(__DIR__, 2) . '/app/validation/AdminLoginValidator.php';

if (isAdminAuthenticated()) {
    redirect(appUrl('admin/dashboard.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isAdminLoginLocked()) {
        flash('error', adminLoginRateLimitMessage());
        redirect(appUrl('admin/login.php'));
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid request. Please try again.');
        redirect(appUrl('admin/login.php'));
    }

    $validator = new AdminLoginValidator();
    $errors = $validator->validate($_POST);

    withOldInput($_POST);

    if ($errors !== []) {
        withErrors($errors);
        flash('error', 'Please review the highlighted fields.');
        redirect(appUrl('admin/login.php'));
    }

    try {
        $repository = new AdminRepository(db());
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $admin = $repository->findByEmail($email);

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            handleAdminLoginFailure();

            if (isAdminLoginLocked()) {
                flash('error', adminLoginRateLimitMessage());
            } else {
                $remainingAttempts = max(0, 5 - getAdminLoginAttempts());
                flash(
                    'error',
                    "Invalid credentials. You have {$remainingAttempts} login attempt(s) remaining before a temporary lockout."
                );
            }

            redirect(appUrl('admin/login.php'));
        }

        resetAdminLoginAttempts();
        clearErrors();
        clearOldInput();
        loginAdmin($admin);
        regenerateCsrfToken();

        redirect(appUrl('admin/dashboard.php'));
    } catch (Throwable $e) {
        logError('Admin login error: ' . $e->getMessage());
        flash('error', 'An unexpected error occurred.');
        redirect(appUrl('admin/login.php'));
    }
}

require_once dirname(__DIR__, 2) . '/app/views/admin/login.php';