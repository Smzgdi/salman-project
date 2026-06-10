<?php
require_once __DIR__ . '/config/db.php';
$page_title = 'Packages';
include __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = mysqli_prepare($conn,
        'SELECT * FROM packages WHERE title LIKE ? OR destination LIKE ? ORDER BY created_at DESC');
    $like = '%' . $q . '%';
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
} else {
    $res = mysqli_query($conn, 'SELECT * FROM packages ORDER BY created_at DESC');
}
?>
<h2>Travel Packages</h2>
<form class="search-form inline" method="get" action="packages.php">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by destination or title">
    <button type="submit" class="btn">Search</button>
</form>

<?php if ($q !== ''): ?>
    <p class="muted">Showing results for "<?= e($q) ?>"</p>
<?php endif; ?>

<div class="card-grid">
    <?php if (mysqli_num_rows($res) === 0): ?>
        <p class="muted">No packages found.</p>
    <?php endif; ?>
    <?php while ($p = mysqli_fetch_assoc($res)): ?>
    <article class="card">
        <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['destination']) ?>" class="card-img">
        <div class="card-body">
            <h3><?= e($p['title']) ?></h3>
            <p class="dest">📍 <?= e($p['destination']) ?> · <?= (int)$p['duration_days'] ?> days</p>
            <p class="price">Rs <?= number_format($p['price'], 0) ?></p>
            <a class="btn" href="package.php?id=<?= (int)$p['id'] ?>">View Details</a>
        </div>
    </article>
    <?php endwhile; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
