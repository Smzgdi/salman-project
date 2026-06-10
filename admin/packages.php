<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Handle add / edit / delete actions.
$action = $_POST['action'] ?? '';

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($conn, 'DELETE FROM packages WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: packages.php');
    exit;
}

if ($action === 'save') {
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $duration    = max(1, (int)($_POST['duration_days'] ?? 1));
    $image_url   = trim($_POST['image_url'] ?? '');

    if ($title !== '' && $destination !== '') {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn,
                'UPDATE packages SET title=?, destination=?, description=?, price=?, duration_days=?, image_url=? WHERE id=?');
            mysqli_stmt_bind_param($stmt, 'sssdisi',
                $title, $destination, $description, $price, $duration, $image_url, $id);
        } else {
            $stmt = mysqli_prepare($conn,
                'INSERT INTO packages (title, destination, description, price, duration_days, image_url) VALUES (?,?,?,?,?,?)');
            mysqli_stmt_bind_param($stmt, 'sssdis',
                $title, $destination, $description, $price, $duration, $image_url);
        }
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: packages.php');
    exit;
}

// Load a package for editing if requested.
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, 'SELECT * FROM packages WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $eid);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$page_title = 'Manage Packages';
include __DIR__ . '/admin_header.php';
?>
<h2>Manage Packages</h2>

<div class="admin-form-card">
    <h3><?= $edit ? 'Edit Package' : 'Add New Package' ?></h3>
    <form method="post" action="packages.php">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
        <div class="form-row">
            <label>Title
                <input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required>
            </label>
            <label>Destination
                <input type="text" name="destination" value="<?= e($edit['destination'] ?? '') ?>" required>
            </label>
        </div>
        <div class="form-row">
            <label>Price (Rs)
                <input type="number" step="0.01" name="price" value="<?= e($edit['price'] ?? '') ?>" required>
            </label>
            <label>Duration (days)
                <input type="number" name="duration_days" value="<?= e($edit['duration_days'] ?? 1) ?>" required>
            </label>
        </div>
        <label>Image URL
            <input type="text" name="image_url" value="<?= e($edit['image_url'] ?? '') ?>">
        </label>
        <label>Description
            <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea>
        </label>
        <button class="btn" type="submit"><?= $edit ? 'Update' : 'Add' ?> Package</button>
        <?php if ($edit): ?><a class="btn-link" href="packages.php">Cancel</a><?php endif; ?>
    </form>
</div>

<table class="data-table">
    <thead><tr><th>Title</th><th>Destination</th><th>Price</th><th>Days</th><th>Actions</th></tr></thead>
    <tbody>
    <?php
    $res = mysqli_query($conn, 'SELECT * FROM packages ORDER BY created_at DESC');
    while ($p = mysqli_fetch_assoc($res)):
    ?>
        <tr>
            <td><?= e($p['title']) ?></td>
            <td><?= e($p['destination']) ?></td>
            <td>Rs <?= number_format($p['price'], 0) ?></td>
            <td><?= (int)$p['duration_days'] ?></td>
            <td>
                <a class="btn-small" href="packages.php?edit=<?= (int)$p['id'] ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this package?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn-small danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
