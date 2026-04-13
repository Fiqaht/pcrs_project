<?php
/**
 * Manage Courses Page (Admin Only)
 * Allows admin to: Add, Edit, and Delete courses.
 * Protected by requireAdmin() — students cannot access this page.
 */

session_start();
include 'config/db.php';
include 'includes/auth.php';

// Only admins can access this page
requireAdmin();

$success = '';
$error   = '';

// -----------------------------------------------------------
// HANDLE: Add New Course (POST)
// -----------------------------------------------------------
if (isset($_POST['add_course'])) {
    $code = strtoupper(trim($_POST['course_code'] ?? ''));
    $name = trim($_POST['course_name'] ?? '');

    if (empty($code) || empty($name)) {
        $error = "Course code and name are required.";
    } else {
        // Check for duplicate course code
        $check = $conn->prepare("SELECT course_id FROM courses WHERE course_code = ?");
        $check->execute([$code]);

        if ($check->fetch()) {
            $error = "Course code '$code' already exists.";
        } else {
            // Insert new course using prepared statement
            $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name) VALUES (?, ?)");
            $stmt->execute([$code, $name]);
            $success = "Course '$code - $name' added successfully.";
        }
    }
}

// -----------------------------------------------------------
// HANDLE: Update Existing Course (POST)
// -----------------------------------------------------------
if (isset($_POST['edit_course'])) {
    $id   = (int) $_POST['course_id'];
    $code = strtoupper(trim($_POST['course_code'] ?? ''));
    $name = trim($_POST['course_name'] ?? '');

    if (empty($code) || empty($name)) {
        $error = "Course code and name are required.";
    } else {
        // Check duplicate — exclude current record
        $check = $conn->prepare("SELECT course_id FROM courses WHERE course_code = ? AND course_id != ?");
        $check->execute([$code, $id]);

        if ($check->fetch()) {
            $error = "Another course with code '$code' already exists.";
        } else {
            $stmt = $conn->prepare("UPDATE courses SET course_code = ?, course_name = ? WHERE course_id = ?");
            $stmt->execute([$code, $name, $id]);
            $success = "Course updated successfully.";
        }
    }
}

// -----------------------------------------------------------
// HANDLE: Delete Course (GET)
// -----------------------------------------------------------
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->execute([$id]);
    $success = "Course deleted successfully.";
}

// Fetch all courses for table display
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1 class="page-title"><i class="bi bi-journal-bookmark-fill text-accent me-2"></i>Manage Courses</h1>
        <p class="page-subtitle">Add, edit, and remove courses from the registration system.</p>
    </div>
    <button class="btn-pcrs-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg"></i> Add New Course
    </button>
</div>

<!-- Feedback Messages -->
<?php if ($success): ?>
    <div class="pcrs-alert success" data-auto-dismiss><i class="bi bi-check-circle-fill"></i> <?= clean($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="pcrs-alert danger" data-auto-dismiss><i class="bi bi-exclamation-circle-fill"></i> <?= clean($error) ?></div>
<?php endif; ?>

<!-- Courses Table Card -->
<div class="pcrs-card">
    <div class="pcrs-card-header">
        <div class="pcrs-card-title">
            <i class="bi bi-table"></i> All Courses
            <span class="mono" style="font-size:12px; color:var(--color-text-muted);"><?= count($courses) ?> total</span>
        </div>
    </div>

    <?php if (empty($courses)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p>No courses found. Add your first course above.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="pcrs-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $i => $course): ?>
                    <tr>
                        <td class="mono" style="color:var(--color-text-muted)"><?= $i + 1 ?></td>
                        <td><span class="course-code-badge"><?= clean($course['course_code']) ?></span></td>
                        <td><?= clean($course['course_name']) ?></td>
                        <td class="text-muted-sm"><?= date('d M Y', strtotime($course['created_at'])) ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- Edit: populate modal via JS, no page reload needed -->
                                <button
                                    class="btn-pcrs-ghost"
                                    onclick="openEditModal(
                                        <?= $course['course_id'] ?>,
                                        '<?= clean($course['course_code']) ?>',
                                        '<?= addslashes(clean($course['course_name'])) ?>'
                                    )">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </button>
                                <!-- Delete: confirm before deleting -->
                                <a href="?delete=<?= $course['course_id'] ?>"
                                   class="btn-pcrs-danger"
                                   data-confirm="Delete course '<?= clean($course['course_code']) ?>'? This will also remove all student registrations for this course.">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- ============================================================
     MODAL: Add New Course
     ============================================================ -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">
                    <i class="bi bi-plus-circle text-accent me-2"></i>Add New Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-3">
                        <label class="pcrs-label">Course Code</label>
                        <input type="text" name="course_code" class="pcrs-input"
                               placeholder="e.g. DFP40443" required maxlength="20">
                        <small style="color:var(--color-text-muted); font-size:12px;">Will be auto-converted to uppercase.</small>
                    </div>
                    <div class="mb-3">
                        <label class="pcrs-label">Course Name</label>
                        <input type="text" name="course_name" class="pcrs-input"
                               placeholder="e.g. Full Stack Web Development" required maxlength="150">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-pcrs-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_course" class="btn-pcrs-primary">
                        <i class="bi bi-plus-lg"></i> Add Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL: Edit Course
     Populated via JavaScript when Edit button is clicked
     ============================================================ -->
<div class="modal fade" id="editCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-fill text-accent me-2"></i>Edit Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <!-- Hidden course ID — filled by JS -->
                <input type="hidden" name="course_id" id="edit_course_id">
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-3">
                        <label class="pcrs-label">Course Code</label>
                        <!-- Fields populated by openEditModal() function below -->
                        <input type="text" name="course_code" id="edit_course_code"
                               class="pcrs-input" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label class="pcrs-label">Course Name</label>
                        <input type="text" name="course_name" id="edit_course_name"
                               class="pcrs-input" required maxlength="150">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-pcrs-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_course" class="btn-pcrs-primary">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/**
 * Open the Edit Course modal and fill it with selected course data.
 * Called when Edit button is clicked — no page reload required.
 *
 * @param {number} id   - Course ID
 * @param {string} code - Course code (e.g. DFP40443)
 * @param {string} name - Course name
 */
function openEditModal(id, code, name) {
    // Populate the hidden and visible input fields
    document.getElementById('edit_course_id').value   = id;
    document.getElementById('edit_course_code').value = code;
    document.getElementById('edit_course_name').value = name;

    // Show the Bootstrap modal
    var modal = new bootstrap.Modal(document.getElementById('editCourseModal'));
    modal.show();
}
</script>

<?php include 'includes/footer.php'; ?>