<?php
/**
 * Drop Course Logic (AJAX Endpoint)
 * Handles the course drop action sent via fetch() from my_courses.php.
 * Returns a JSON response indicating success or failure.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Must be logged in
requireLogin();

// Set response as JSON
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

$courseId  = (int) ($_POST['course_id'] ?? 0);
$studentId = $_SESSION['user_id'];

if (!$courseId) {
    echo json_encode(['success' => false, 'message' => 'Invalid course ID.']);
    exit();
}

// Verify that this student is actually enrolled in the course before dropping
$check = $conn->prepare("SELECT reg_id FROM registrations WHERE student_id = ? AND course_id = ?");
$check->execute([$studentId, $courseId]);

if (!$check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'You are not enrolled in this course.']);
    exit();
}

// Delete the registration record
$stmt = $conn->prepare("DELETE FROM registrations WHERE student_id = ? AND course_id = ?");
$stmt->execute([$studentId, $courseId]);

echo json_encode(['success' => true, 'message' => 'Course dropped successfully.']);
