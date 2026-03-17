<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Require the user to be logged in.
 * Redirects to login.php if not authenticated.
 */
function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ../public/login.php');
        exit;
    }
}

/**
 * Require the user to have admin role.
 * Redirects to profile.php if not admin.
 */
function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ../public/profile.php?error=access_denied');
        exit;
    }
}

/**
 * Check if the current session belongs to an admin.
 */
function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Return the current logged-in user's ID.
 */
function currentUserId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

/**
 * Return a safe display name for the current user.
 */
function currentUserDisplay(): string {
    return htmlspecialchars(($_SESSION['firstname'] ?? '') . ' ' . ($_SESSION['lastname'] ?? ''));
}
