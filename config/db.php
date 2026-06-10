<?php
// Database connection (XAMPP defaults: user "root", empty password).
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'travel_booking';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error()
        . '<br>Make sure MySQL is running in XAMPP and you imported sql/schema.sql.');
}
mysqli_set_charset($conn, 'utf8mb4');
