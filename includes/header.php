<?php if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Admission System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>🎓 Online Admission System</h1>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="../admin/dashboard.php">Admin Dashboard</a>
            <?php else: ?>
                <a href="../user/dashboard.php">Dashboard</a>
            <?php endif; ?>
            <a href="../auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="../index.php">Home</a>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>