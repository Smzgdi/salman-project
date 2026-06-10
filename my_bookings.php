<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$user_id = current_user_id();

// Handle cancellation (only the owner's own pending/confirmed bookings).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel_id = (int)$_POST['cancel_id'];
    $stmt = mysqli_prepare($conn,
        "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $cancel_id, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: my_bookings.php?cancelled=1');
    exit;
}

$stmt = mysqli_prepare($conn,
    'SELECT b.*, p.title, p.destination
     FROM bookings b JOIN packages p ON p.id = b.package_id
     WHERE b.user_id = ? ORDER BY b.created_at DESC');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$page_title = 'My Bookings';
include __DIR__ . '/includes/header.php';
?>
<h2>My Bookings</h2>
<?php if (isset($_GET['booked'])): ?>
    <p class="alert success">Booking confirmed! See it below.</p>
<?php elseif (isset($_GET['cancelled'])): ?>
    <p class="alert success">Booking cancelled.</p>
<?php endif; ?>

<?php if (mysqli_num_rows($res) === 0): ?>
    <p class="muted">You have no bookings yet. <a href="packages.php">Browse packages</a>.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr><th>Package</th><th>Destination</th><th>Travel Date</th>
            <th>Travelers</th><th>Total</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
    <?php while ($b = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['destination']) ?></td>
            <td><?= e($b['travel_date']) ?></td>
            <td><?= (int)$b['travelers'] ?></td>
            <td>Rs <?= number_format($b['total_price'], 0) ?></td>
            <td><span class="badge <?= e($b['status']) ?>"><?= e($b['status']) ?></span></td>
            <td>
                <?php if ($b['status'] !== 'cancelled'): ?>
                <form method="post" onsubmit="return confirm('Cancel this booking?');">
                    <input type="hidden" name="cancel_id" value="<?= (int)$b['id'] ?>">
                    <button class="btn-small danger">Cancel</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
