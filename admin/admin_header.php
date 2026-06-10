<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($page_title) ? e($page_title) : 'Admin' ?> · TravelEase</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="navbar admin">
    <div class="nav-inner">
        <a class="brand" href="index.php">⚙ TravelEase Admin</a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="packages.php">Packages</a>
            <a href="bookings.php">Bookings</a>
            <a href="../index.php">View Site</a>
            <a href="../logout.php" class="btn-link">Logout</a>
        </nav>
    </div>
</header>
<main class="container">
