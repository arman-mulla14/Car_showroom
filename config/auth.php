<?php
/**
 * Authentication Helper - Ishwarpur Car Showroom
 * Session-based login check
 * Include this in pages that require login
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * Returns true if session has user data
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if current user is Admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require login - redirect to index.php if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl() . 'index.php');
        exit;
    }
}

/**
 * Require admin role - redirect to user home if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . getBaseUrl() . 'user/home.php');
        exit;
    }
}

/**
 * Get base URL for redirects (works from any folder)
 */
function getBaseUrl() {
    $script = $_SERVER['SCRIPT_NAME'];
    $path = dirname($script);
    // If we are in admin or user folder, go up two levels
    if (strpos($path, '/admin') !== false || strpos($path, '\\admin') !== false) {
        return '../';
    }
    if (strpos($path, '/user') !== false || strpos($path, '\\user') !== false) {
        return '../';
    }
    if (strpos($path, '/config') !== false || strpos($path, '\\config') !== false) {
        return '../';
    }
    return './';
}

/**
 * Get current logged-in user ID
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}
