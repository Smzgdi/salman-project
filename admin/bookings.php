<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Update booking status.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
        $stmt = mysqli_prepare($conn, 'UPDATE bookings SET status = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: bookings.php');
    exit;
}

$page_title = 'Manage Bookings';
include __DIR__ . '/admin_header.php';

$res = mysqli_query($conn,
    'SELECT b.*, u.name AS customer, p.title
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     JOIN packages p ON p.id = b.package_id
     ORDER BY b.created_at DESC');
?>
<h2>Manage Bookings</h2>
<table class="data-table">
    <thead><tr><th>#</th><th>Customer</th><th>Package</th><th>Date</th>
               <th>Travelers</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (mysqli_num_rows($res) === 0): ?>
        <tr><td colspan="7" class="muted">No bookings yet.</td></tr>
    <?php endif; ?>
    <?php while ($b = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= (int)$b['id'] ?></td>
            <td><?= e($b['customer']) ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['travel_date']) ?></td>
            <td><?= (int)$b['travelers'] ?></td>
            <td>Rs <?= number_format($b['total_price'], 0) ?></td>
            <td>
                <form method="post" class="status-form">
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <?php foreach (['pending','confirmed','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
