<?php
/**
 * Dashboard (index.php)
 * Main landing page after login.
 * Shows summary statistics and quick action cards.
 * Content differs based on user role (Admin vs Student).
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Protect this page — redirect to login if not authenticated
requireLogin();

// --- Fetch summary statistics for the dashboard cards ---

// Total courses available in the system
$totalCourses = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();

// Total registered students
$totalStudents = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'Student'")->fetchColumn();

if (isAdmin()) {
    // Admin: see total registrations across all students
    $totalRegistrations = $conn->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
} else {
    // Student: see only their own registered courses count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM registrations WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $totalRegistrations = $stmt->fetchColumn();
}

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">
        <?= isAdmin() ? 'Admin Dashboard' : 'Student Dashboard' ?>
    </h1>
    <p class="page-subtitle">
        Welcome back, <strong style="color: var(--color-accent)"><?= clean($_SESSION['name']) ?></strong>!
        Here's an overview of the system.
    </p>
</div>

<!-- Summary Stat Cards -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon teal">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <div>
                <div class="stat-value"><?= $totalCourses ?></div>
                <div class="stat-label">Total Courses Available</div>
            </div>
        </div>
    </div>

    <?php if (isAdmin()): ?>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-value"><?= $totalStudents ?></div>
                <div class="stat-label">Registered Students</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="stat-value"><?= $totalRegistrations ?></div>
                <div class="stat-label">
                    <?= isAdmin() ? 'Total Enrollments' : 'Courses Enrolled' ?>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Quick Action Cards -->
<div class="row g-3">

    <?php if (isAdmin()): ?>
    <!-- Admin quick actions -->
    <div class="col-md-6">
        <div class="pcrs-card" style="border-color: rgba(45,212,191,0.3);">
            <div class="pcrs-card-header">
                <div class="pcrs-card-title">
                    <i class="bi bi-journal-bookmark-fill"></i> Course Management
                </div>
            </div>
            <p style="color: var(--color-text-secondary); font-size:14px; margin-bottom:16px;">
                Add, update, or remove courses from the system. Manage course codes and names.
            </p>
            <a href="manage_courses.php" class="btn-pcrs-primary">
                <i class="bi bi-arrow-right-circle"></i> Manage Courses
            </a>
        </div>
    </div>

    <?php else: ?>
    <!-- Student quick actions -->
    <div class="col-md-6">
        <div class="pcrs-card" style="border-color: rgba(45,212,191,0.3);">
            <div class="pcrs-card-header">
                <div class="pcrs-card-title">
                    <i class="bi bi-plus-circle-fill"></i> Course Registration
                </div>
            </div>
            <p style="color: var(--color-text-secondary); font-size:14px; margin-bottom:16px;">
                Browse and register for available courses this semester.
            </p>
            <a href="register_course.php" class="btn-pcrs-primary">
                <i class="bi bi-arrow-right-circle"></i> Register Now
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="pcrs-card" style="border-color: rgba(56,139,253,0.3);">
            <div class="pcrs-card-header">
                <div class="pcrs-card-title">
                    <i class="bi bi-collection-fill"></i> My Courses
                </div>
            </div>
            <p style="color: var(--color-text-secondary); font-size:14px; margin-bottom:16px;">
                View all courses you are currently enrolled in and drop if needed.
            </p>
            <a href="my_courses.php" class="btn-pcrs-primary" style="background: var(--color-info);">
                <i class="bi bi-arrow-right-circle"></i> View My Courses
            </a>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
