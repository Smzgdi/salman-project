<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT id, name, password, role FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role']      = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
        exit;
    }
    $error = 'Invalid email or password.';
}

$page_title = 'Login';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <h2>Log in</h2>
    <?php if (isset($_GET['registered'])): ?>
        <p class="alert success">Account created! Please log in.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alert error"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn">Log In</button>
    </form>
    <p class="muted">No account? <a href="register.php">Sign up</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
