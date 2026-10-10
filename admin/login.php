<?php
session_start();
require '../config/db.php';
require '../classes/AdminAuth.php';

$auth = new AdminAuth($pdo);

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($auth->login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

require '../includes/admin_header.php';
?>

<main class="container admin-box">
    <h1>Admin Login</h1>

    <?php if ($error !== ''): ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="plan-btn">Log In</button>
    </form>
</main>

<?php require '../includes/admin_footer.php'; ?>