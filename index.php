<?php
require_once __DIR__ . '/config/db.php';
$page_title = 'Home';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Plan your next trip with ease</h1>
    <p>Search destinations, browse travel packages, and book in minutes.</p>
    <form class="search-form" method="get" action="packages.php">
        <input type="text" name="q" placeholder="Where do you want to go? (e.g. Hunza)">
        <button type="submit" class="btn">Search Destinations</button>
    </form>
</section>

<section>
    <h2>Featured Packages</h2>
    <div class="card-grid">
        <?php
        $res = mysqli_query($conn, 'SELECT * FROM packages ORDER BY created_at DESC LIMIT 3');
        while ($p = mysqli_fetch_assoc($res)):
        ?>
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
    <p style="text-align:center;margin-top:20px;">
        <a class="btn-link" href="packages.php">Browse all packages →</a>
    </p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
