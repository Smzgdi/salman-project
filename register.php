<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($name === '')                          $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($password) < 6)                 $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'An account with that email already exists.';
        }
        mysqli_stmt_close($stmt);
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: login.php?registered=1');
        exit;
    }
}

$page_title = 'Sign Up';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <h2>Create your account</h2>
    <?php foreach ($errors as $err): ?>
        <p class="alert error"><?= e($err) ?></p>
    <?php endforeach; ?>
    <form method="post" action="register.php">
        <label>Full Name
            <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <label>Confirm Password
            <input type="password" name="confirm" required>
        </label>
        <button type="submit" class="btn">Sign Up</button>
    </form>
    <p class="muted">Already have an account? <a href="login.php">Log in</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
