<?php
// One-time setup: creates the default admin account with a correctly hashed password.
// Visit http://localhost/travel-booking/setup.php once, then delete this file.
require_once __DIR__ . '/config/db.php';

$admin_email = 'admin@travel.com';
$admin_pass  = 'admin123';

$stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ?');
mysqli_stmt_bind_param($stmt, 's', $admin_email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($exists) {
    echo 'Admin account already exists. You can delete setup.php now.';
} else {
    $hash = password_hash($admin_pass, PASSWORD_DEFAULT);
    $name = 'Administrator';
    $role = 'admin';
    $stmt = mysqli_prepare($conn, 'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssss', $name, $admin_email, $hash, $role);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "Admin created.<br>Email: <b>$admin_email</b><br>Password: <b>$admin_pass</b>"
       . '<br><br>Please delete setup.php now for security.';
}
