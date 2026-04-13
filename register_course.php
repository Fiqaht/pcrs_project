<?php
/**
 * Register Course Page (Student Only)
 * Students can browse all available courses and register for them.
 * Features AJAX live search for quick course lookup.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Only logged-in students can access this page
requireLogin();

// Redirect admin away — they don't register courses
if (isAdmin()) {
    header("Location: manage_courses.php");
    exit();
}

$success = '';
$error   = '';

// -----------------------------------------------------------
// HANDLE: Course Registration (POST)
// -----------------------------------------------------------
if (isset($_POST['enroll'])) {
    $courseId  = (int) $_POST['course_id'];
    $studentId = $_SESSION['user_id'];

    // Check if student is already registered for this course
    $check = $conn->prepare("SELECT reg_id FROM registrations WHERE student_id = ? AND course_id = ?");
    $check->execute([$studentId, $courseId]);

    if ($check->fetch()) {
        $error = "You are already registered for this course.";
    } else {
        // Register the student for the selected course
        $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id) VALUES (?, ?)");
        $stmt->execute([$studentId, $courseId]);
        $success = "Course registered successfully!";
    }
}

// Fetch all available courses for the table
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();

// Fetch the IDs of courses already registered by this student
// Used to disable the Register button for already-enrolled courses
$regStmt = $conn->prepare("SELECT course_id FROM registrations WHERE student_id = ?");
$regStmt->execute([$_SESSION['user_id']]);
$enrolledIds = $regStmt->fetchAll(PDO::FETCH_COLUMN); // Returns a flat array of course IDs

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-plus-circle-fill text-accent me-2"></i>Register Course</h1>
    <p class="page-subtitle">Search and register for courses available this semester.</p>
</div>

<!-- Feedback Messages -->
<?php if ($success): ?>
    <div class="pcrs-alert success" data-auto-dismiss><i class="bi bi-check-circle-fill"></i> <?= clean($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="pcrs-alert danger" data-auto-dismiss><i class="bi bi-exclamation-circle-fill"></i> <?= clean($error) ?></div>
<?php endif; ?>

<!-- Course List Card -->
<div class="pcrs-card">
    <div class="pcrs-card-header">
        <div class="pcrs-card-title">
            <i class="bi bi-list-ul"></i> Available Courses
        </div>
        <!-- AJAX Live Search Input -->
        <div class="search-wrap" style="width:280px;">
            <i class="bi bi-search"></i>
            <input
                type="text"
                id="courseSearch"
                class="pcrs-input"
                placeholder="Search course..."
                autocomplete="off"
            >
            <!-- Dropdown to show live search results -->
            <div id="search-results"></div>
        </div>
    </div>

    <?php if (empty($courses)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p>No courses available at the moment.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive" id="courses-table-wrap">
            <table class="pcrs-table" id="courses-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $i => $course): ?>
                    <?php $isEnrolled = in_array($course['course_id'], $enrolledIds); ?>
                    <tr>
                        <td class="mono" style="color:var(--color-text-muted)"><?= $i + 1 ?></td>
                        <td><span class="course-code-badge"><?= clean($course['course_code']) ?></span></td>
                        <td><?= clean($course['course_name']) ?></td>
                        <td>
                            <?php if ($isEnrolled): ?>
                                <!-- Already enrolled badge -->
                                <span style="font-size:12px; color:var(--color-success); font-weight:600;">
                                    <i class="bi bi-check-circle-fill"></i> Enrolled
                                </span>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--color-text-muted);">
                                    Available
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isEnrolled): ?>
                                <!-- Disable button if already enrolled -->
                                <button class="btn-pcrs-ghost" disabled style="opacity:0.4; cursor:not-allowed;">
                                    <i class="bi bi-check2"></i> Registered
                                </button>
                            <?php else: ?>
                                <!-- Registration form — one per row -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="course_id" value="<?= $course['course_id'] ?>">
                                    <button type="submit" name="enroll" class="btn-pcrs-primary">
                                        <i class="bi bi-plus-lg"></i> Register
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- AJAX Live Search Script -->
<script src="js/ajax_search.js"></script>

<?php include 'includes/footer.php'; ?>
