<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Day Plan With Me</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="dashboard.php" class="logo">Admin Panel</a>
        <span>
            <a href="../index.php" class="plan-link">View Site</a>
            <?php if (isset($_SESSION['admin_id'])): ?>
                &nbsp; <a href="logout.php" class="plan-link">Log Out</a>
            <?php endif; ?>
        </span>
    </nav>