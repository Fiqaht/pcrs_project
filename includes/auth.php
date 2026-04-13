<?php
/**
 * Authentication Helper
 * Contains reusable functions for session management and access control.
 * Include this file on any page that requires login protection.
 */

/**
 * Ensure the user is logged in.
 * If not, redirect them to the login page immediately.
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Ensure only Admin users can access a page.
 * Redirects non-admins back to the dashboard.
 */
function requireAdmin() {
    requireLogin(); // First check if logged in
    if ($_SESSION['role'] !== 'Admin') {
        header("Location: index.php");
        exit();
    }
}

/**
 * Check if the current logged-in user is an Admin.
 * Returns true/false — useful for showing/hiding UI elements.
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

/**
 * Sanitize output to prevent XSS attacks.
 * Always use this when displaying user-submitted data in HTML.
 *
 * @param string $data - Raw input string
 * @return string - HTML-safe string
 */
function clean($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
