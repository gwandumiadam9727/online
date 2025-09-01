
<?php
require '../config/db.php';

$token = $_GET['token'] ?? '';
$message = '';
$messageType = '';

if ($token) {
    // Check if token exists and is not verified
    $stmt = mysqli_prepare($connection, "SELECT user_id, is_verified FROM users WHERE token = ?");
    if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    } else {
        $message = "System error. Please try again later.";
        $messageType = 'error';
    }
    
    if ($user) {
        if ($user['is_verified'] == 1) {
            $message = "Your email is already verified. You can <a href='login.php'>login now</a>.";
            $messageType = 'success';
        } else {
            // Verify the user
            $stmt = mysqli_prepare($connection, "UPDATE users SET is_verified = 1, token = NULL WHERE token = ?");
            if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $token);
            
            if (mysqli_stmt_execute($stmt)) {
                    $message = "Email verified successfully! You can now <a href='login.php'>login to your account</a>.";
                $messageType = 'success';
                } else {
                    $message = "Verification failed. Please try again or contact support.";
                    $messageType = 'error';
                }
                mysqli_stmt_close($stmt);
            } else {
                $message = "System error. Please try again later.";
                $messageType = 'error';
            }
        }
    } else {
        $message = "Invalid or expired verification link.";
        $messageType = 'error';
    }
} else {
    $message = "Invalid verification link.";
    $messageType = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - Online Admission System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }
        
        .viewport {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            margin-top: 0px;
            width: 100%;
        }
        
        header {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            background: #2c3e50;
        }
        
        header img {
            height: 60px;
            margin-right: 15px;
            border-radius: 18%;
            width: 60px;
            object-fit: cover;
        }
        
        .title-text h1 {
            margin: 0;
            font-size: 22px;
        }
        
        .title-text p {
            margin: 0;
            font-size: 14px;
            color: #bdc3c7;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #dfdaeb;
            padding: 10px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .menu a {
            margin-right: 20px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        
        .menu a:hover {
            color: #3498db;
        }
        
        .login {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .register-btn, .login-btn {
            background-color: #2c3e50;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .register-btn:hover, .login-btn:hover {
            background-color: #34495e;
        }
        
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
.alert {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
        }
        
.alert.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
        
.alert.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
        
        .alert a {
            color: #155724;
            text-decoration: none;
            font-weight: bold;
        }
        
        .alert.error a {
            color: #721c24;
        }
        
        .alert a:hover {
            text-decoration: underline;
        }
        
        .action-buttons {
            margin-top: 30px;
        }
        
        .btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 0 10px;
            transition: background 0.3s ease;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-secondary {
            background: #95a5a6;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px 0;
            width: 100%;
            margin-top: 40px;
        }
</style>
</head>
<body>
    <!-- Header -->
    <div class="viewport">
        <header>
            <img src="../assets/images/icon.png" alt="Logo">
            <div class="title-text">
                <h1>Excellence University</h1>
                <p>Online Admission Portal</p>
            </div>
        </header>
    </div>
    
    <!-- Navigation -->
    <div class="navbar">
        <div class="menu">
            <a href="../index.php">Home</a>
            <a href="../COURSE.HTML">Programs</a>
            <a href="../about.html">About Us</a>
            <a href="../contact.html">Contact</a>
        </div>
        <div class="login">
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="icon">
            <?php if ($messageType === 'success'): ?>
                ✅
            <?php else: ?>
                ❌
            <?php endif; ?>
        </div>
        
        <h1>📧 Email Verification</h1>

        <div class="alert <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>

        <div class="action-buttons">
            <?php if ($messageType === 'success'): ?>
                <a href="login.php" class="btn">Login Now</a>
            <?php else: ?>
                <a href="register.php" class="btn">Register Again</a>
                <a href="login.php" class="btn btn-secondary">Go to Login</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Online Admission System. All rights reserved.</p>
    </footer>
</body>
</html>