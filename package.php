<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM packages WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$p) {
    $page_title = 'Not found';
    include __DIR__ . '/includes/header.php';
    echo '<p class="muted">Package not found. <a href="packages.php">Back to packages</a></p>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $p['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="detail">
    <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['destination']) ?>" class="detail-img">
    <div class="detail-info">
        <h2><?= e($p['title']) ?></h2>
        <p class="dest">📍 <?= e($p['destination']) ?> · <?= (int)$p['duration_days'] ?> days</p>
        <p class="price">Rs <?= number_format($p['price'], 0) ?> <span class="muted">per traveler</span></p>
        <p><?= nl2br(e($p['description'])) ?></p>

        <?php if (is_logged_in()): ?>
            <form class="book-form" method="post" action="book.php">
                <input type="hidden" name="package_id" value="<?= (int)$p['id'] ?>">
                <label>Travel Date
                    <input type="date" name="travel_date" min="<?= date('Y-m-d') ?>" required>
                </label>
                <label>Travelers
                    <input type="number" name="travelers" value="1" min="1" max="20" required>
                </label>
                <button type="submit" class="btn">Book Now</button>
            </form>
        <?php else: ?>
            <p class="alert">Please <a href="login.php">log in</a> to book this package.</p>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
