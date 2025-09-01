<?php
require '../includes/auth.php';
require '../config/db.php';
requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f7fa;
        }
        .welcome-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="welcome-content">
        <h1> Welcome to Your Dashboard!</h1>
        <p>Select an option from the sidebar to get started.</p>
    </div>
</body>
</html>