<?php
/**
 * AJAX Course Search Endpoint
 * Called by ajax_search.js when the user types in the search box.
 * Returns a JSON array of matching courses.
 * This file should NOT be accessed directly — only via AJAX fetch().
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Protect endpoint — must be logged in
requireLogin();

// Set response type to JSON so the browser interprets it correctly
header('Content-Type: application/json');

// Get the search query from the URL parameter
$query = trim($_GET['q'] ?? '');

// If query is too short, return empty result
if (strlen($query) < 2) {
    echo json_encode([]);
    exit();
}

// Search for courses where code OR name matches the query
// LIKE with % allows partial matching (e.g. "full" matches "Full Stack...")
$stmt = $conn->prepare("
    SELECT course_id, course_code, course_name
    FROM courses
    WHERE course_code LIKE ? OR course_name LIKE ?
    ORDER BY course_code ASC
    LIMIT 10
");

// Wrap query with % for partial matching on both sides
$like = '%' . $query . '%';
$stmt->execute([$like, $like]);
$results = $stmt->fetchAll();

// Return the matching courses as a JSON array
echo json_encode($results);
