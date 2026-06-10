<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($page_title) ? e($page_title) : 'TravelEase' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="nav-inner">
        <a class="brand" href="index.php">✈ TravelEase</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="packages.php">Packages</a>
            <?php if (is_logged_in()): ?>
                <a href="my_bookings.php">My Bookings</a>
                <?php if (is_admin()): ?>
                    <a href="admin/index.php">Admin</a>
                <?php endif; ?>
                <span class="nav-user">Hi, <?= e(current_user_name()) ?></span>
                <a href="logout.php" class="btn-link">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-link">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
