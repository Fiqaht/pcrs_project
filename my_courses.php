<?php
/**
 * My Courses Page (Student Only)
 * Dynamically loads enrolled courses via AJAX (load_my_courses.php).
 * Drop course is also handled via AJAX (drop_logic.php) — no page refresh.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

requireLogin();

if (isAdmin()) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1 class="page-title"><i class="bi bi-collection-fill text-accent me-2"></i>My Courses</h1>
        <p class="page-subtitle">Courses you are currently enrolled in this semester.</p>
    </div>
    <a href="register_course.php" class="btn-pcrs-primary">
        <i class="bi bi-plus-lg"></i> Add More
    </a>
</div>

<!-- Alert area — success/error messages appear here after AJAX actions -->
<div id="alert-area"></div>

<!-- Course List Card -->
<div class="pcrs-card">
    <div class="pcrs-card-header">
        <div class="pcrs-card-title">
            <i class="bi bi-journal-check"></i> Enrolled Courses
            <!-- Updates dynamically after drop -->
            <span class="mono" id="course-count" style="font-size:12px; color:var(--color-text-muted);"></span>
        </div>
    </div>

    <!-- Populated by AJAX call to load_my_courses.php -->
    <div id="courses-container">
        <div class="empty-state">
            <i class="bi bi-arrow-repeat" style="animation: spin 1s linear infinite;"></i>
            <p>Loading your courses...</p>
        </div>
    </div>
</div>

<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

<script>
/**
 * Load enrolled courses via AJAX on page load.
 * Fetches HTML from load_my_courses.php and injects into #courses-container.
 */
function loadMyCourses() {
    fetch('load_my_courses.php')
        .then(res => res.text())
        .then(html => {
            document.getElementById('courses-container').innerHTML = html;

            // Update the course count badge
            const rows    = document.querySelectorAll('#courses-container tbody tr');
            const countEl = document.getElementById('course-count');
            if (countEl) countEl.textContent = rows.length + ' course(s)';

            // Attach drop listeners after HTML is injected
            attachDropListeners();
        })
        .catch(() => {
            document.getElementById('courses-container').innerHTML =
                '<div class="pcrs-alert danger"><i class="bi bi-exclamation-circle-fill"></i> Failed to load courses.</div>';
        });
}

/**
 * Attach click listeners to all Drop buttons.
 * Called after AJAX injects the course table into the page.
 */
function attachDropListeners() {
    document.querySelectorAll('.drop-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const courseId   = this.getAttribute('data-course-id');
            const courseCode = this.getAttribute('data-course-code');

            if (!confirm("Drop '" + courseCode + "'? You can re-register later.")) return;

            // Send drop request to drop_logic.php via AJAX POST
            const formData = new FormData();
            formData.append('course_id', courseId);

            fetch('drop_logic.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                showAlert(data.success ? 'success' : 'danger', data.message);

                // Reload the course list without page refresh
                if (data.success) loadMyCourses();
            })
            .catch(() => {
                showAlert('danger', 'Something went wrong. Please try again.');
            });
        });
    });
}

/**
 * Display a temporary alert in the #alert-area div.
 * Auto-dismisses after 4 seconds.
 */
function showAlert(type, message) {
    const icon = type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill';
    document.getElementById('alert-area').innerHTML =
        `<div class="pcrs-alert ${type}"><i class="bi bi-${icon}"></i> ${message}</div>`;
    setTimeout(() => { document.getElementById('alert-area').innerHTML = ''; }, 4000);
}

// Trigger AJAX load when page is ready
document.addEventListener('DOMContentLoaded', loadMyCourses);
</script>

<?php include 'includes/footer.php'; ?>
