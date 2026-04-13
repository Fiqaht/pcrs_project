<?php
/**
 * User Registration Page
 * Allows new students to create an account.
 * Passwords are hashed using bcrypt before storing in the database.
 */

session_start();
include 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error   = '';
$success = '';

if (isset($_POST['register'])) {

    $name     = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($password) || empty($confirm)) {
        $error = "All fields are required.";
    } elseif (strlen($name) < 3) {
        $error = "Username must be at least 3 characters long.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE name = ?");
        $check->execute([$name]);

        if ($check->fetch()) {
            $error = "Username already taken. Please choose another.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (name, password, role) VALUES (?, ?, 'Student')");
            $stmt->execute([$name, $hashedPassword]);
            $success = "Account created successfully! You can now log in.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register &mdash; PCRS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .input-password-wrap { position: relative; }
        .input-password-wrap .pcrs-input { padding-right: 44px; }
        .btn-eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--color-text-muted);
            cursor: pointer;
            font-size: 17px;
            padding: 0;
            display: flex;
            align-items: center;
            transition: color 0.2s ease;
        }
        .btn-eye:hover { color: var(--color-accent); }
    </style>
</head>
<body class="login-body">

<div class="login-page">
    <div class="login-card">

        <div class="login-logo-wrap">
            <img src="assets/logo.png" alt="Politeknik Sultan Idris Shah" class="login-logo-img">
        </div>

        <h1 class="login-title">Create Account</h1>
        <p class="login-institution">Politeknik Sultan Idris Shah</p>
        <p class="login-subtitle">Register as a new student in PCRS</p>

        <?php if ($success): ?>
            <div class="pcrs-alert success" data-auto-dismiss>
                <i class="bi bi-check-circle-fill"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="pcrs-alert danger" data-auto-dismiss>
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm" novalidate>

            <div class="mb-3">
                <label class="pcrs-label" for="name">
                    <i class="bi bi-person"></i> Username
                </label>
                <input type="text" id="name" name="name" class="pcrs-input"
                    placeholder="Choose a username (min. 3 chars)"
                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                <small class="text-danger d-none" id="name-error">Username must be at least 3 characters.</small>
            </div>

            <div class="mb-3">
                <label class="pcrs-label" for="password">
                    <i class="bi bi-lock"></i> Password
                </label>
                <div class="input-password-wrap">
                    <input type="password" id="password" name="password" class="pcrs-input"
                        placeholder="Min. 6 characters" required>
                    <button type="button" class="btn-eye" onclick="togglePassword('password', 'eye-password')">
                        <i class="bi bi-eye" id="eye-password"></i>
                    </button>
                </div>
                <small class="text-danger d-none" id="password-error">Password must be at least 6 characters.</small>
            </div>

            <div class="mb-4">
                <label class="pcrs-label" for="confirm_password">
                    <i class="bi bi-lock-fill"></i> Confirm Password
                </label>
                <div class="input-password-wrap">
                    <input type="password" id="confirm_password" name="confirm_password" class="pcrs-input"
                        placeholder="Re-enter your password" required>
                    <button type="button" class="btn-eye" onclick="togglePassword('confirm_password', 'eye-confirm')">
                        <i class="bi bi-eye" id="eye-confirm"></i>
                    </button>
                </div>
                <small class="text-danger d-none" id="confirm-error">Passwords do not match.</small>
            </div>

            <button type="submit" name="register" class="btn-pcrs-primary w-100 justify-content-center">
                <i class="bi bi-person-check"></i> Create Account
            </button>
        </form>

        <div class="login-divider"><span>or</span></div>

        <p class="text-center" style="font-size:13px; color: var(--color-text-secondary);">
            Already have an account?
            <a href="login.php" style="color: var(--color-accent); font-weight:600;">Sign in</a>
        </p>

        <div class="login-card-footer">
            <i class="bi bi-shield-lock-fill"></i>
            Secured system &bull; Politeknik Sultan Idris Shah &copy; <?= date('Y') ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

document.getElementById('registerForm').addEventListener('submit', function (e) {
    let valid = true;
    const name     = document.getElementById('name');
    const password = document.getElementById('password');
    const confirm  = document.getElementById('confirm_password');

    ['name-error', 'password-error', 'confirm-error'].forEach(id => {
        document.getElementById(id).classList.add('d-none');
    });
    [name, password, confirm].forEach(el => el.style.borderColor = '');

    if (name.value.trim().length < 3) {
        document.getElementById('name-error').classList.remove('d-none');
        name.style.borderColor = 'var(--color-danger)';
        valid = false;
    }
    if (password.value.length < 6) {
        document.getElementById('password-error').classList.remove('d-none');
        password.style.borderColor = 'var(--color-danger)';
        valid = false;
    }
    if (password.value !== confirm.value) {
        document.getElementById('confirm-error').classList.remove('d-none');
        confirm.style.borderColor = 'var(--color-danger)';
        valid = false;
    }
    if (!valid) e.preventDefault();
});
</script>
</body>
</html>