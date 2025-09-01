<?php
// Start session to check if user is already logged in
session_start();

// If logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Admission System - Excellence University</title>
    <link rel="icon" type="image/x-icon" href="./assets/images/icon.png">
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .viewport {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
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
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: background-color 0.3s ease;
        }
        
        .register-btn:hover, .login-btn:hover {
            background-color: #34495e;
        }
        
        .tanzania {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .tanzania h1 {
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .tanzania p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .cards-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 40px 20px;
            flex: 1;
        }
        
        .card {
            flex: 1 1 350px;
            max-width: 400px;
            padding: 25px;
            background-color: #2c3e50;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            color: #fff;
        }
        
        .card h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #3498db;
        }
        
        .actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .action-btn {
            width: 100%;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #ff6ec4, #7873f5);
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            opacity: 1;
            transform: translateY(-3px);
            background: #0c8eab;
        }
        
        .dates-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .date-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            background-color: #34495e;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .date-item:hover {
            background-color: #0c8eab;
        }
        
        .date-label {
            font-weight: bold;
        }
        
        .date-value {
            font-weight: normal;
        }
        
        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px 0;
            width: 100%;
            margin-top: auto;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .menu {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            .menu a {
                margin-right: 0;
            }
            
            .cards-container {
                flex-direction: column;
                align-items: center;
            }
            
            .card {
                width: 100%;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="viewport">
        <header onclick="window.location.href='./index.php'">
    <img src="./assets/images/icon.png" alt="Logo">
    <div class="title-text">
      <h1>Excellence University</h1>
      <p>Online Admission Portal</p>
    </div>
  </header>
    </div>

   <div class="navbar">
  <div class="menu">
            <a href="./index.php">Home</a>
            <a href="./courses.php">Programs</a>
            <a href="./about.html">About Us</a>
            <a href="./contact.html">Contact</a>
  </div>
  <div class="login">
            <button class="register-btn" onclick="window.location.href='./auth/register.php';">Register</button>
      <button class="login-btn" onclick="window.location.href='./auth/login.php';">Login</button>
  </div>
</div>

<div class="tanzania">
        <h1>Welcome to Online Admission Portal</h1>
    <p>Start your educational journey with Excellence University</p>
</div>
    
<div class="cards-container">
  <div class="card">
    <h2>Quick Actions</h2>
    <div class="actions">
      <button class="action-btn" onclick="window.location.href='./auth/register.php';">Click to Apply</button>
                <button class="action-btn" onclick="window.location.href='./courses.php';">Programs Offered</button>
                <button class="action-btn" onclick="window.location.href='./how-to-apply.html';">How to Apply</button>
    </div>
  </div>

  <div class="card">
    <h2>Important Dates</h2>
    <div class="dates-list">
      <div class="date-item">
        <span class="date-label">Application Start:</span>
                    <span class="date-value">September 1, 2025</span>
      </div>
      <div class="date-item">
        <span class="date-label">Application Deadline:</span>
                    <span class="date-value">October 31, 2025</span>
      </div>
      <div class="date-item">
        <span class="date-label">Entrance Test:</span>
                    <span class="date-value">November 15, 2025</span>
      </div>
      <div class="date-item">
        <span class="date-label">Results Announcement:</span>
                    <span class="date-value">December 1, 2025</span>
    </div>
  </div>
</div>
    </div>
  
    <footer class="footer">
        <p>© 2025 Online Admission System. All rights reserved.</p>
</footer>
</body>
</html>
<style>
.viewport{
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            margin-top: 0px;
            width: 100%;
        }
       html, body {
  margin: 0;
  padding: 0;
  background-color: white;
  overflow-x: hidden;
  height: 100%;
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

.login{
     display: flex;
  align-items: center;
  gap: 20px;
}
.register-btn {
  background-color: #2c3e50;
  color: white;
  padding: 8px 16px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-left: 10px;
  transition: background-color 0.3s ease;
}

.register-btn:hover {
  background-color: #34495e;
}

.login-btn {
  background-color: #2c3e50;
  color: white;
  padding: 8px 16px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.login-btn:hover {
  background-color: #34495e;
}

.pius{
    display: flex;
    gap: 30%;
}

.cards-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center; 
  margin: 40px 20px;
}

.card {
  flex: 1 1 350px; 
  max-width: 400px;
  padding: 25px;
  background-color: #2c3e50;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
  color: #fff;
  font-family: Arial, sans-serif;
}

.actions {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.action-btn {
  width: 100%;
  padding: 15px 20px;
  font-size: 16px;
  font-weight: bold;
  border: none;
  border-radius: 8px;
  background: linear-gradient(90deg, #ff6ec4, #7873f5);
  color: #fff;
  cursor: pointer;
  transition: all 0.3s ease;
}

.action-btn:hover {
  opacity: 1;
  transform: translateY(-3px);
  background: #0c8eab;
}

.dates-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.date-item {
  display: flex;
  justify-content: space-between;
  padding: 12px 15px;
  background-color: #34495e;
  border-radius: 8px;
  transition: 0.3s;
}

.date-item:hover {
  background-color: #0c8eab;
}

.date-label {
  font-weight: bold;
}

.date-value {
  font-weight: normal;
}

 .tanzania{
            text-align: center;
}

.footer {
  background-color: #2c3e50;
  color: white;
  text-align: center;
  padding: 15px 0;
  width: 100%;
  margin-top: auto; 
}
   
    body {
      margin: 0;
      font-family: Arial, sans-serif;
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


</style>