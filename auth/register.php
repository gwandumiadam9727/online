<?php
require '../config/db.php';
session_start();

// Load PHPMailer
require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require '../vendor/phpmailer/phpmailer/src/SMTP.php';
require '../vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$message = '';
$messageType = '';
$first_name = '';
$middle_name = '';
$surname = '';
$index_number = '';
$email = '';

// First, ensure the users table exists with correct structure
$create_users_table = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    surname VARCHAR(100) NOT NULL,
    index_number VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('applicant', 'admin') DEFAULT 'applicant',
    is_verified BOOLEAN DEFAULT FALSE,
    token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!mysqli_query($connection, $create_users_table)) {
    $message = "Database setup error: " . mysqli_error($connection);
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $index_number = trim($_POST['index_number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($first_name) || empty($surname) || empty($index_number) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Please fill in all required fields.";
        $messageType = 'error';
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match. Please try again.";
        $messageType = 'error';
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
        $messageType = 'error';
    } else {
        // Check if email already exists
        $stmt = mysqli_prepare($connection, "SELECT user_id FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
                $message = "An account with this email already exists. Please use a different email or login.";
            $messageType = 'error';
        } else {
                // Check if index number already exists
                $stmt2 = mysqli_prepare($connection, "SELECT user_id FROM users WHERE index_number = ?");
                if ($stmt2) {
                    mysqli_stmt_bind_param($stmt2, "s", $index_number);
                    mysqli_stmt_execute($stmt2);
                    $result2 = mysqli_stmt_get_result($stmt2);
                    
                    if (mysqli_num_rows($result2) > 0) {
                        $message = "An account with this index number already exists. Please use a different index number.";
                        $messageType = 'error';
                    } else {
                        // Create user account
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $token = bin2hex(random_bytes(32));
                        
                        $stmt3 = mysqli_prepare($connection, "INSERT INTO users (first_name, middle_name, surname, index_number, email, password, role, is_verified, token) VALUES (?, ?, ?, ?, ?, ?, 'applicant', 1, ?)");
                        if ($stmt3) {
                            mysqli_stmt_bind_param($stmt3, "sssssss", $first_name, $middle_name, $surname, $index_number, $email, $hashed_password, $token);
                            
                                                    if (mysqli_stmt_execute($stmt3)) {
                            $message = "Account created successfully! You can now login.";
                        $messageType = 'success';
                        
                            // Clear form data
                            $first_name = $middle_name = $surname = $index_number = $email = '';
                        } else {
                                $message = "Registration failed. Please try again later.";
                        $messageType = 'error';
                    }
                            mysqli_stmt_close($stmt3);
                } else {
                            $message = "System error. Please try again later.";
                    $messageType = 'error';
                }
                    }
                    mysqli_stmt_close($stmt2);
                } else {
                    $message = "System error. Please try again later.";
                    $messageType = 'error';
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "System error. Please try again later.";
        $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Online Admission System</title>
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
            cursor: pointer;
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
            padding: 4px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            line-height: 1.2;
            min-width: 0;
        }
        
        .register-btn:hover, .login-btn:hover {
            background-color: #34495e;
        }
        
        .container {
            max-width: 760px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            animation: slideInUp 0.6s ease-out;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .icon {
            font-size: 2.5em;
            color: #3498db;
            margin-bottom: 12px;
            margin-top: 20px;
            text-align: center;
            animation: bounce 2s infinite;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-8px);
            }
            60% {
                transform: translateY(-4px);
            }
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.8em;
        }
        
        p {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 18px;
        }
        
        .form-row {
            display: block;
            margin-bottom: 16px;
        }
        
        .form-group {
            width: 100%;
            text-align: left;
            margin-bottom: 16px;
        }
        
        .form-group.full-width {
            width: 100%;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
            font-size: 0.9em;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 5px;
            width: 100%;
        }
        
        .input-group input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #ecf0f1;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            text-align: left;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            transform: translateY(-1px);
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            color: #7f8c8d;
            transition: all 0.3s ease;
            padding: 3px;
            border-radius: 50%;
        }
        
        .password-toggle:hover {
            color: #3498db;
            background: rgba(52, 152, 219, 0.1);
            transform: translateY(-50%) scale(1.1);
        }
        
        .password-requirements {
            font-size: 0.8em;
            color: #7f8c8d;
            margin-top: 5px;
            padding: 6px;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 3px solid #3498db;
            text-align: left;
            width: 100%;
        }
        
        button[type="submit"] {
            width: 100%;
            background: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 16px;
        }
        
        button[type="submit"]:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
.alert {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 16px;
            text-align: center;
            animation: slideInDown 0.5s ease-out;
            font-weight: 500;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
        
        .login-link {
            text-align: center;
            margin-top: 18px;
            color: #7f8c8d;
        }
        
        .login-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            padding: 6px 10px;
            border-radius: 4px;
}
        
        .login-link a:hover {
            color: #2980b9;
            background: rgba(52, 152, 219, 0.1);
            transform: translateY(-1px);
        }
        
        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px 0;
            width: 100%;
            margin-top: 25px;
        }
        
        @media (max-width: 768px) {
            .container {
             margin: 15px;
             padding: 20px 15px;
        }
}
</style>

</head>
<body>
    <!-- Header -->
    <div class="viewport">
        <header onclick="window.location.href='../index.php'">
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
            <a href="./index.php">Home</a>
            <a href="./COURSE.HTML">Programs</a>
            <a href="./about.html">About Us</a>
            <a href="./contact.html">Contact</a>
        </div>
      
        <div class="login">
            <button class="register-btn" onclick="window.location.href='register.php';">Register</button>
            <button class="login-btn" onclick="window.location.href='login.php';">Login</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="icon">REGISTER</div>
        <h1>Create Your Account</h1>
        <p>Join Excellence University to start your academic journey</p>
        
        <?php if ($message): ?>
            <div class="alert <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="registerForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <div class="input-group">
                        <input type="text" id="first_name" name="first_name" required 
                               value="<?php echo htmlspecialchars($first_name); ?>"
                               placeholder="Enter your first name">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <div class="input-group">
                        <input type="text" id="middle_name" name="middle_name" 
                               value="<?php echo htmlspecialchars($middle_name); ?>"
                               placeholder="Enter your middle name (optional)">
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="surname">Surname *</label>
                    <div class="input-group">
                        <input type="text" id="surname" name="surname" required 
                               value="<?php echo htmlspecialchars($surname); ?>"
                               placeholder="Enter your surname">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="index_number">Index Number *</label>
                    <div class="input-group">
                        <input type="text" id="index_number" name="index_number" required 
                               placeholder="e.g., S1234-0000-2021"
                               value="<?php echo htmlspecialchars($index_number); ?>">
                    </div>
                </div>
            </div>
            
            <div class="form-group full-width">
                <label for="email">Email Address *</label>
                <div class="input-group">
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($email); ?>"
                           placeholder="Enter your email address">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" required 
                               minlength="8" placeholder="Minimum 8 characters">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">✓</button>
                    </div>
                    <div class="password-requirements">Password must be at least 8 characters long</div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <div class="input-group">
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               minlength="8" placeholder="Confirm your password">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">✓</button>
                    </div>
                </div>
            </div>
            
            <button type="submit">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Online Admission System. All rights reserved.</p>
    </footer>
    
    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = '✗';
            } else {
                input.type = 'password';
                button.textContent = '✓';
            }
        }
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match! Please try again.');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                return false;
            }
        });
        
        // Form submission animation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const button = e.target.querySelector('button[type="submit"]');
            button.textContent = 'Creating Account...';
            button.style.background = '#95a5a6';
        });
        
        // Input focus animations
        document.querySelectorAll('.input-group input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>