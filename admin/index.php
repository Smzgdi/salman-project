<?php
require_once __DIR__ . '/../config/db.php';
$page_title = 'Dashboard';
include __DIR__ . '/admin_header.php';

$users    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
$packages = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM packages'))[0];
$bookings = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM bookings'))[0];
$revenue  = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status!='cancelled'"))[0];
?>
<h2>Dashboard</h2>
<div class="stat-grid">
    <div class="stat"><span class="stat-num"><?= (int)$users ?></span>Customers</div>
    <div class="stat"><span class="stat-num"><?= (int)$packages ?></span>Packages</div>
    <div class="stat"><span class="stat-num"><?= (int)$bookings ?></span>Bookings</div>
    <div class="stat"><span class="stat-num">Rs <?= number_format($revenue, 0) ?></span>Revenue</div>
</div>
<p style="margin-top:24px;">
    <a class="btn" href="packages.php">Manage Packages</a>
    <a class="btn" href="bookings.php">Manage Bookings</a>
</p>
<?php include __DIR__ . '/../includes/footer.php'; ?>
