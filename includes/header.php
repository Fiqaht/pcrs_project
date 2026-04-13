<?php

/**
 * Header Component
 * Renders the top navbar and left sidebar navigation.
 * Automatically shows/hides menu items based on user role.
 * Include this at the top of every protected page.
 */

// Determine the current page filename for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCRS &mdash; Polytechnic Course Registration System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <?php if (isset($_SESSION['user_id'])): ?>

        <!-- ============================================================
     TOP NAVBAR
     Fixed at top — shows Politeknik logo, system name, user info
     ============================================================ -->
        <nav class="pcrs-navbar">
            <div class="navbar-brand-wrap">

                <!-- Hamburger toggle for mobile sidebar -->
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <!-- Politeknik Sultan Idris Shah Logo -->
                <img src="assets/logo.png" alt="Politeknik Sultan Idris Shah" class="navbar-logo">

                <!-- System name text -->
                <div class="brand-text">
                    <span class="brand-title">PCRS</span>
                    <span class="brand-sub">Polytechnic Course Registration System</span>
                </div>
            </div>

            <div class="navbar-right">

                <!-- Notification bell -->
                <button class="nav-icon-btn" title="Notifications">
                    <i class="bi bi-bell"></i>
                </button>

                <!-- User profile chip -->
                <div class="user-chip">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?= clean($_SESSION['name']) ?></span>
                        <span class="user-role <?= $_SESSION['role'] === 'Admin' ? 'role-admin' : 'role-student' ?>">
                            <?= clean($_SESSION['role']) ?>
                        </span>
                    </div>
                </div>

                <!-- Logout button -->
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>

        <!-- ============================================================
     SIDEBAR NAVIGATION
     Fixed left panel — links differ by role
     ============================================================ -->
        <aside class="pcrs-sidebar" id="pcrs-sidebar">

            <!-- Sidebar top branding with logo -->
            <div class="sidebar-brand">
                <img src="assets/logo.png" alt="Politeknik" class="sidebar-logo">
                <div>
                    <div class="sidebar-brand-title">PCRS</div>
                    <div class="sidebar-brand-sub">Sultan Idris Shah</div>
                </div>
            </div>

            <div class="sidebar-divider"></div>

            <!-- Navigation links -->
            <div class="sidebar-section-label">Main Menu</div>
            <nav class="sidebar-nav">

                <!-- Dashboard — all roles -->
                <a href="index.php" class="sidebar-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <?php if (isAdmin()): ?>
                    <!-- Admin only -->
                    <div class="sidebar-section-label">Administration</div>
                    <a href="manage_courses.php" class="sidebar-link <?= $currentPage === 'manage_courses.php' ? 'active' : '' ?>">
                        <i class="bi bi-journal-bookmark-fill"></i>
                        <span>Manage Courses</span>
                    </a>
                    <!-- Manage Users — Admin can view, change roles, delete students -->
                    <a href="manage_users.php" class="sidebar-link <?= $currentPage === 'manage_users.php' ? 'active' : '' ?>">
                        <i class="bi bi-people-fill"></i>
                        <span>Manage Users</span>
                    </a>

                <?php else: ?>
                    <!-- Student only -->
                    <div class="sidebar-section-label">My Learning</div>
                    <a href="register_course.php" class="sidebar-link <?= $currentPage === 'register_course.php' ? 'active' : '' ?>">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Register Course</span>
                    </a>
                    <a href="my_courses.php" class="sidebar-link <?= $currentPage === 'my_courses.php' ? 'active' : '' ?>">
                        <i class="bi bi-collection-fill"></i>
                        <span>My Courses</span>
                    </a>
                <?php endif; ?>

            </nav>

            <!-- Sidebar footer -->
            <div class="sidebar-footer">
                <i class="bi bi-shield-check"></i>
                <span>PCRS v1.0 &bull; Secure</span>
            </div>
        </aside>

        <!-- Main content wrapper -->
        <div class="pcrs-content" id="pcrs-content">

        <?php endif; ?>