<?php
/**
 * Logout
 * Destroys the user session and redirects to the login page.
 * This effectively logs the user out of the system.
 */

session_start();

// Remove all session variables (user_id, name, role, etc.)
session_unset();

// Destroy the session completely
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
