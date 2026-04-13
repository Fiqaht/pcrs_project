<?php
/**
 * Manage Users Page (Admin Only)
 * Admin can view all users, change roles, delete accounts,
 * view each student's enrolled courses, drop enrollments,
 * and manually enroll students into courses.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

requireAdmin();

$success = '';
$error   = '';

// -----------------------------------------------------------
// HANDLE: Change user role
// -----------------------------------------------------------
if (isset($_POST['change_role'])) {
    $userId  = (int) $_POST['user_id'];
    $newRole = $_POST['role'] ?? '';

    if ($userId === (int) $_SESSION['user_id']) {
        $error = "You cannot change your own role.";
    } elseif (!in_array($newRole, ['Admin', 'Student'])) {
        $error = "Invalid role selected.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE user_id = ?");
        $stmt->execute([$newRole, $userId]);
        $success = "User role updated successfully.";
    }
}

// -----------------------------------------------------------
// HANDLE: Delete user account
// -----------------------------------------------------------
if (isset($_GET['delete'])) {
    $userId = (int) $_GET['delete'];

    if ($userId === (int) $_SESSION['user_id']) {
        $error = "You cannot delete your own account.";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        $success = "User deleted successfully.";
    }
}

// -----------------------------------------------------------
// HANDLE: Drop a student's course enrollment (Admin kick)
// -----------------------------------------------------------
if (isset($_POST['drop_enrollment'])) {
    $regId     = (int) $_POST['reg_id'];
    $studentId = (int) $_POST['student_id'];

    $stmt = $conn->prepare("DELETE FROM registrations WHERE reg_id = ? AND student_id = ?");
    $stmt->execute([$regId, $studentId]);
    $success = "Student enrollment removed successfully.";
}

// -----------------------------------------------------------
// HANDLE: Admin manually enroll student into a course
// -----------------------------------------------------------
if (isset($_POST['add_enrollment'])) {
    $studentId = (int) $_POST['student_id'];
    $courseId  = (int) $_POST['course_id'];

    if (!$studentId || !$courseId) {
        $error = "Invalid student or course.";
    } else {
        // Check if already enrolled — prevent duplicate
        $check = $conn->prepare("SELECT reg_id FROM registrations WHERE student_id = ? AND course_id = ?");
        $check->execute([$studentId, $courseId]);

        if ($check->fetch()) {
            $error = "Student is already enrolled in this course.";
        } else {
            // Insert new enrollment record
            $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id) VALUES (?, ?)");
            $stmt->execute([$studentId, $courseId]);
            $success = "Student enrolled into course successfully.";
        }
    }
}

// -----------------------------------------------------------
// Fetch all users
// -----------------------------------------------------------
$users = $conn->query("SELECT * FROM users ORDER BY role ASC, name ASC")->fetchAll();

// -----------------------------------------------------------
// Fetch all courses (for the enroll dropdown)
// -----------------------------------------------------------
$allCourses = $conn->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();

// -----------------------------------------------------------
// Fetch enrollments for a specific student (when view is clicked)
// -----------------------------------------------------------
$viewStudentId      = isset($_GET['view']) ? (int) $_GET['view'] : null;
$viewStudentName    = '';
$studentEnrollments = [];
$enrolledCourseIds  = []; // Track already enrolled course IDs

if ($viewStudentId) {
    // Get student name
    $stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ?");
    $stmt->execute([$viewStudentId]);
    $viewStudent = $stmt->fetch();
    if ($viewStudent) $viewStudentName = $viewStudent['name'];

    // Get all courses this student is enrolled in
    $stmt = $conn->prepare("
        SELECT r.reg_id, r.reg_date, c.course_id, c.course_code, c.course_name
        FROM registrations r
        JOIN courses c ON r.course_id = c.course_id
        WHERE r.student_id = ?
        ORDER BY r.reg_date DESC
    ");
    $stmt->execute([$viewStudentId]);
    $studentEnrollments = $stmt->fetchAll();

    // Collect enrolled course IDs to exclude from the add dropdown
    foreach ($studentEnrollments as $enroll) {
        $enrolledCourseIds[] = $enroll['course_id'];
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title"><i class="bi bi-people-fill text-accent me-2"></i>Manage Users</h1>
    <p class="page-subtitle">View, manage roles, enrollments, and remove user accounts.</p>
</div>

<!-- Feedback Messages -->
<?php if ($success): ?>
    <div class="pcrs-alert success" data-auto-dismiss><i class="bi bi-check-circle-fill"></i> <?= clean($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="pcrs-alert danger" data-auto-dismiss><i class="bi bi-exclamation-circle-fill"></i> <?= clean($error) ?></div>
<?php endif; ?>

<!-- ============================================================
     STUDENT ENROLLMENT PANEL
     Shows when admin clicks "View Courses" on a student
     ============================================================ -->
<?php if ($viewStudentId && $viewStudentName): ?>
<div class="pcrs-card" style="border-color: rgba(56,139,253,0.4);">
    <div class="pcrs-card-header">
        <div class="pcrs-card-title">
            <i class="bi bi-collection-fill" style="color:var(--color-info)"></i>
            Enrolled Courses —
            <span style="color:var(--color-accent)"><?= clean($viewStudentName) ?></span>
            <span class="mono" style="font-size:12px; color:var(--color-text-muted);">
                <?= count($studentEnrollments) ?> course(s)
            </span>
        </div>
        <a href="manage_users.php" class="btn-pcrs-ghost">
            <i class="bi bi-x-lg"></i> Close
        </a>
    </div>

    <!-- ----------------------------------------------------------
         ADD ENROLLMENT FORM
         Admin manually enroll student into a course
         ---------------------------------------------------------- -->
    <?php
    // Filter out courses the student is already enrolled in
    $availableCourses = array_filter($allCourses, function($c) use ($enrolledCourseIds) {
        return !in_array($c['course_id'], $enrolledCourseIds);
    });
    ?>

    <div style="padding: 0 0 20px; border-bottom: 1px solid var(--color-border); margin-bottom: 20px;">
        <p style="font-size:13px; color:var(--color-text-secondary); margin-bottom:12px;">
            <i class="bi bi-plus-circle-fill" style="color:var(--color-success)"></i>
            <strong>Enroll student into a course:</strong>
        </p>

        <?php if (empty($availableCourses)): ?>
            <!-- All courses already enrolled -->
            <div class="pcrs-alert info">
                <i class="bi bi-info-circle-fill"></i>
                This student is already enrolled in all available courses.
            </div>
        <?php else: ?>
            <!-- Enroll form — dropdown of available courses -->
            <form method="POST" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <input type="hidden" name="student_id" value="<?= $viewStudentId ?>">

                <select name="course_id" class="pcrs-input pcrs-select"
                        style="width: 320px; padding: 9px 36px 9px 12px; font-size:14px;">
                    <option value="">— Select a course to enroll —</option>
                    <?php foreach ($availableCourses as $course): ?>
                        <option value="<?= $course['course_id'] ?>">
                            <?= clean($course['course_code']) ?> — <?= clean($course['course_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" name="add_enrollment" class="btn-pcrs-primary">
                    <i class="bi bi-plus-lg"></i> Enroll Student
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Current enrollments table -->
    <?php if (empty($studentEnrollments)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p><?= clean($viewStudentName) ?> has not enrolled in any courses yet.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="pcrs-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Enrolled On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($studentEnrollments as $i => $enroll): ?>
                    <tr>
                        <td class="mono" style="color:var(--color-text-muted)"><?= $i + 1 ?></td>
                        <td><span class="course-code-badge"><?= clean($enroll['course_code']) ?></span></td>
                        <td><?= clean($enroll['course_name']) ?></td>
                        <td class="text-muted-sm"><?= date('d M Y, g:i A', strtotime($enroll['reg_date'])) ?></td>
                        <td>
                            <!-- Admin kick student from this course -->
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="reg_id"     value="<?= $enroll['reg_id'] ?>">
                                <input type="hidden" name="student_id" value="<?= $viewStudentId ?>">
                                <button type="submit" name="drop_enrollment" class="btn-pcrs-danger"
                                    data-confirm="Remove <?= clean($viewStudentName) ?> from '<?= clean($enroll['course_code']) ?>'?">
                                    <i class="bi bi-x-circle-fill"></i> Kick
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ============================================================
     USERS TABLE
     ============================================================ -->
<div class="pcrs-card">
    <div class="pcrs-card-header">
        <div class="pcrs-card-title">
            <i class="bi bi-table"></i> All Users
            <span class="mono" style="font-size:12px; color:var(--color-text-muted);"><?= count($users) ?> total</span>
        </div>
    </div>

    <?php if (empty($users)): ?>
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <p>No users found.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="pcrs-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Registered On</th>
                        <th>Enrollments</th>
                        <th>Change Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $user): ?>
                    <?php
                        // Count enrollments per student
                        $countStmt = $conn->prepare("SELECT COUNT(*) FROM registrations WHERE student_id = ?");
                        $countStmt->execute([$user['user_id']]);
                        $enrollCount = $countStmt->fetchColumn();
                    ?>
                    <tr>
                        <td class="mono" style="color:var(--color-text-muted)"><?= $i + 1 ?></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div class="user-avatar" style="width:32px; height:32px; font-size:13px; flex-shrink:0;">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                                <?= clean($user['name']) ?>
                                <?php if ($user['user_id'] == $_SESSION['user_id']): ?>
                                    <span style="font-size:11px; color:var(--color-accent); font-family:'DM Mono',monospace;">(you)</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span style="font-size:12px; font-weight:600; font-family:'DM Mono',monospace;
                                color: <?= $user['role'] === 'Admin' ? 'var(--color-warning)' : 'var(--color-accent)' ?>">
                                <?= clean($user['role']) ?>
                            </span>
                        </td>
                        <td class="text-muted-sm"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        <td>
                            <?php if ($user['role'] === 'Student'): ?>
                                <!-- View/manage enrollments button -->
                                <a href="?view=<?= $user['user_id'] ?>#enrollment-panel"
                                   class="btn-pcrs-ghost"
                                   style="font-size:13px; padding: 6px 12px;
                                   <?= $viewStudentId == $user['user_id'] ? 'color:var(--color-accent); border-color:var(--color-accent);' : '' ?>">
                                    <i class="bi bi-eye-fill"></i>
                                    <?= $enrollCount ?> course(s)
                                </a>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--color-text-muted);">— Admin</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display:flex; gap:8px; align-items:center;">
                                <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                <select name="role" class="pcrs-input pcrs-select"
                                        style="padding: 6px 32px 6px 10px; width:120px; font-size:13px;">
                                    <option value="Student" <?= $user['role'] === 'Student' ? 'selected' : '' ?>>Student</option>
                                    <option value="Admin"   <?= $user['role'] === 'Admin'   ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" name="change_role"
                                        class="btn-pcrs-ghost" style="padding: 6px 12px; font-size:13px;">
                                    <i class="bi bi-check-lg"></i> Save
                                </button>
                            </form>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--color-text-muted);">Cannot edit own role</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $user['user_id'] ?>"
                                   class="btn-pcrs-danger"
                                   data-confirm="Delete user '<?= clean($user['name']) ?>'? This will also remove all their course registrations.">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </a>
                            <?php else: ?>
                                <span style="font-size:12px; color:var(--color-text-muted);">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>