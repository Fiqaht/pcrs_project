<?php
/**
 * Login Page
 * Handles user authentication.
 * Checks username and password against the database,
 * verifies hashed password, then starts a session.
 */

session_start();
include 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username or password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; PCRS</title>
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

        <h1 class="login-title">PCRS</h1>
        <p class="login-institution">Politeknik Sultan Idris Shah</p>
        <p class="login-subtitle">Sign in to Course Registration System</p>

        <?php if ($error): ?>
            <div class="pcrs-alert danger" data-auto-dismiss>
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm" novalidate>

            <div class="mb-3">
                <label class="pcrs-label" for="username">
                    <i class="bi bi-person"></i> Username
                </label>
                <input type="text" id="username" name="username" class="pcrs-input"
                    placeholder="Enter your username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    required autocomplete="username">
                <small class="text-danger d-none" id="username-error">Username is required.</small>
            </div>

            <div class="mb-4">
                <label class="pcrs-label" for="password">
                    <i class="bi bi-lock"></i> Password
                </label>
                <div class="input-password-wrap">
                    <input type="password" id="password" name="password" class="pcrs-input"
                        placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="btn-eye" onclick="togglePassword('password', 'eye-password')">
                        <i class="bi bi-eye" id="eye-password"></i>
                    </button>
                </div>
                <small class="text-danger d-none" id="password-error">Password is required.</small>
            </div>

            <button type="submit" name="login" class="btn-pcrs-primary w-100 justify-content-center">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>
        </form>

        <div class="login-divider"><span>or</span></div>

        <p class="text-center" style="font-size:13px; color: var(--color-text-secondary);">
            Don't have an account?
            <a href="register_user.php" style="color: var(--color-accent); font-weight:600;">Register here</a>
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

document.getElementById('loginForm').addEventListener('submit', function (e) {
    let valid = true;
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const uErr = document.getElementById('username-error');
    const pErr = document.getElementById('password-error');

    uErr.classList.add('d-none');
    pErr.classList.add('d-none');
    username.style.borderColor = '';
    password.style.borderColor = '';

    if (!username.value.trim()) {
        uErr.classList.remove('d-none');
        username.style.borderColor = 'var(--color-danger)';
        valid = false;
    }
    if (!password.value) {
        pErr.classList.remove('d-none');
        password.style.borderColor = 'var(--color-danger)';
        valid = false;
    }
    if (!valid) e.preventDefault();
});
</script>
</body>
</html>