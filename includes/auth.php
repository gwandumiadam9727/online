<?php
session_start();
require_once '../config/db.php';

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function requireAdmin() {
    global $connection;
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }
    
    $stmt = mysqli_prepare($connection, "SELECT role FROM users WHERE user_id = ?");
    if (!$stmt) {
        error_log("Database error: " . mysqli_error($connection));
        die("System error. Please try again later.");
    }
    
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if (!$user) {
        // User not found in database - clear session and redirect to login
        session_unset();
        session_destroy();
        header("Location: ../auth/login.php?error=session_expired");
        exit;
    }
    
    if (strtolower(trim($user['role'])) !== 'admin') {
        header("Location: ../user/dashboard.php?error=access_denied");
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>