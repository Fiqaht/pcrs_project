<?php
/**
 * AJAX Load My Courses Endpoint
 * Called via fetch() from my_courses.php to dynamically load
 * the student's enrolled courses WITHOUT refreshing the page.
 * Returns an HTML fragment that gets injected into the page.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Protect endpoint — must be logged in as Student
requireLogin();

// Fetch this student's registered courses with full course details
$stmt = $conn->prepare("
    SELECT c.course_id, c.course_code, c.course_name, r.reg_date
    FROM registrations r
    JOIN courses c ON r.course_id = c.course_id
    WHERE r.student_id = ?
    ORDER BY r.reg_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myCourses = $stmt->fetchAll();

// If no courses, return empty state HTML
if (empty($myCourses)) {
    echo '
    <div class="empty-state">
        <i class="bi bi-journal-x"></i>
        <p>You have not registered for any courses yet.</p>
        <a href="register_course.php" class="btn-pcrs-primary mt-3" style="display:inline-flex;">
            <i class="bi bi-plus-lg"></i> Browse Courses
        </a>
    </div>';
    exit();
}

// Build and return the table HTML
echo '<div class="table-responsive">
    <table class="pcrs-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';

foreach ($myCourses as $i => $course) {
    $code = htmlspecialchars($course['course_code'], ENT_QUOTES, 'UTF-8');
    $name = htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8');
    $date = date('d M Y, g:i A', strtotime($course['reg_date']));
    $id   = $course['course_id'];

    echo "
        <tr>
            <td class='mono' style='color:var(--color-text-muted)'>" . ($i + 1) . "</td>
            <td><span class='course-code-badge'>{$code}</span></td>
            <td>{$name}</td>
            <td class='text-muted-sm'>{$date}</td>
            <td>
                <button
                    class='btn-pcrs-danger drop-btn'
                    data-course-id='{$id}'
                    data-course-code='{$code}'>
                    <i class='bi bi-x-circle-fill'></i> Drop
                </button>
            </td>
        </tr>";
}

echo '  </tbody>
    </table>
</div>';
