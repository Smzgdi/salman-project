<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: packages.php');
    exit;
}

$package_id  = (int)($_POST['package_id'] ?? 0);
$travel_date = $_POST['travel_date'] ?? '';
$travelers   = max(1, (int)($_POST['travelers'] ?? 1));

// Fetch package to compute price server-side (never trust client totals).
$stmt = mysqli_prepare($conn, 'SELECT price FROM packages WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $package_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$pkg = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$pkg || $travel_date === '') {
    header('Location: packages.php');
    exit;
}

$total   = $pkg['price'] * $travelers;
$user_id = current_user_id();

$stmt = mysqli_prepare($conn,
    'INSERT INTO bookings (user_id, package_id, travel_date, travelers, total_price)
     VALUES (?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'iisid', $user_id, $package_id, $travel_date, $travelers, $total);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: my_bookings.php?booked=1');
exit;
