<?php
require '../config/db.php';
session_start();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
if (empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format. Please enter a valid email address.";
    } else {
        $stmt = mysqli_prepare($connection, "SELECT user_id, email, password, first_name, surname, is_verified, role FROM users WHERE email = ?");
        if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

                if (password_verify($password, $user['password'])) {
                    $dbRole = strtolower(trim($user['role'] ?? ''));
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['surname'] = $user['surname'];

                    // Check user role and redirect accordingly
                    if ($dbRole === 'admin') {
                        $_SESSION['role'] = 'admin';
                        header("Location: ../admin/dashboard.php");
                        exit();
                    } else {
                        $_SESSION['role'] = 'applicant';
                        header("Location: ../user/dashboard.php");
                        exit();
                    }
                } else {
                    $error = "Invalid email or password. Please try again.";
                }
            } else {
                $error = "Invalid email or password. Please try again.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "System error. Please try again later.";
        }
    }
 }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Admission System</title>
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
            max-width: 500px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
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
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 1.8em;
        }
        
        p {
            color: #7f8c8d;
            margin-bottom: 18px;
        }
        
        .form-group {
            margin-bottom: 16px;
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
            margin-bottom: 16px;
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

      .links {
            margin-top: 16px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
      }

      .links a {
            color: #3498db;
        text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
      }

      .links a:hover {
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
        
        @media (max-width: 600px) {
            .container {
                margin: 15px;
                padding: 20px 15px;
            }
            
            .links {
                flex-direction: column;
                align-items: center;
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
            <a href="../index.php">Home</a>
            <a href="../courses.php">Programs</a>
            <a href="../about.html">About Us</a>
            <a href="../contact.html">Contact</a>
        </div>
        <div class="login">
            <button class="register-btn" onclick="window.location.href='register.php';">Register</button>
            <button class="login-btn" onclick="window.location.href='login.php';">Login</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="icon">LOGIN</div>
        <h1>Login to Your Account</h1>
        <p>Sign in to continue your application</p>
        
        <?php if (isset($_GET['registered']) && $_GET['registered'] === 'success'): ?>
            <div class="alert success">
                Registration completed successfully! You can now login with your credentials.
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
      <div class="input-group">
                    <input type="email" id="email" name="email" required 
                           placeholder="Enter your email address">
                </div>
      </div>

            <div class="form-group">
                <label for="password">Password</label>
      <div class="input-group">
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">✓</button>
                </div>
      </div>

            <button type="submit">Sign In</button>
        </form>

      <div class="links">
            <a href="forgot-password.php">Forgot Password?</a>
            <a href="register.php">Create New Account</a>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Online Admission System. All rights reserved.</p>
    </footer>
    
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(inputId) {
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
        
        // Form submission animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = e.target.querySelector('button[type="submit"]');
            button.textContent = 'Signing In...';
            button.style.background = '#95a5a6';
        });
    </script>
  </body>
</html>
