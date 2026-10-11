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

    $result = $auth->login($username, $password);

    if ($result === 'ok') {
        header('Location: dashboard.php');
        exit;
    }

    if ($result === 'locked') {
        $error = 'Too many failed attempts. This account is locked for 15 minutes.';
    } else {
        $error = 'Invalid username or password.';
    }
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