<?php 
require '../includes/auth.php'; 
require '../config/db.php';
requireAdmin(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Admission System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 35px;
            margin-bottom: 30px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .menu-item {
            background: #ecf0f1;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            transition: all 0.3s ease;
        }
        .menu-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .menu-item h2 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .menu-item p {
            color: #7f8c8d;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .menu-item a {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .menu-item a:hover {
            background: #2980b9;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .recent-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .recent-section h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 12px solid #ecf0f1;
            padding-bottom: 15px;
        }
        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .recent-item:hover {
            background: #e9ecef;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .user-details h4 {
            margin: 0;
            color: #2c3e50;
        }
        .user-details p {
            margin: 5px 0 0 0;
            color: #7f8c8d;
            font-size: 0.9em;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h1> ADMIN DASHBOARD</h1>
        
        <div class="stats">
            <?php
            // Get statistics with error handling
            $total_applications = 0;
            $pending_applications = 0;
            $total_courses = 0;
            $total_users = 0;
            
            $result = mysqli_query($connection, "SELECT COUNT(*) FROM applications");
            if ($result) {
                $total_applications = mysqli_fetch_array($result)[0];
                mysqli_free_result($result);
            }
            
            $result = mysqli_query($connection, "SELECT COUNT(*) FROM applications WHERE status='submitted'");
            if ($result) {
                $pending_applications = mysqli_fetch_array($result)[0];
                mysqli_free_result($result);
            }
            
            $result = mysqli_query($connection, "SELECT COUNT(*) FROM courses");
            if ($result) {
                $total_courses = mysqli_fetch_array($result)[0];
                mysqli_free_result($result);
            }
            
            $result = mysqli_query($connection, "SELECT COUNT(*) FROM users WHERE role='applicant'");
            if ($result) {
                $total_users = mysqli_fetch_array($result)[0];
                mysqli_free_result($result);
            }
            ?>
            
            <div class="stat-card">
                <div class="stat-number"><?= $total_applications ?></div>
                <div class="stat-label">Total Applications</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $pending_applications ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_courses ?></div>
                <div class="stat-label">Active Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Registered Users</div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="recent-section">
            <h1> Recent Applications</h1>
            <?php
            $recent_apps = mysqli_query($connection, "
                SELECT a.*, u.first_name, u.surname, u.index_number, c.name as course_name 
                FROM applications a 
                JOIN users u ON a.user_id = u.user_id 
                JOIN courses c ON a.course_id = c.course_id 
                ORDER BY a.created_at DESC 
                LIMIT 5
            ");
            
            if ($recent_apps && mysqli_num_rows($recent_apps) > 0) {
                while ($app = mysqli_fetch_assoc($recent_apps)) {
                    $status_class = 'status-pending';
                    if ($app['status'] === 'approved') $status_class = 'status-approved';
                    if ($app['status'] === 'rejected') $status_class = 'status-rejected';
                    
                    echo "<div class='recent-item'>";
                    echo "<div class='user-info'>";
                    echo "<div class='user-avatar'>" . strtoupper(substr($app['first_name'], 0, 1)) . "</div>";
                    echo "<div class='user-details'>";
                    echo "<h4>{$app['first_name']} {$app['surname']}</h4>";
                    echo "<p>Index: {$app['index_number']} | Course: {$app['course_name']}</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "<span class='status-badge {$status_class}'>" . ucfirst($app['status']) . "</span>";
                    echo "</div>";
                }
                mysqli_free_result($recent_apps);
            } else {
                echo "<p style='text-align: center; color: #7f8c8d;'>No applications found.</p>";
            }
            ?>
        </div>

        <div class="menu-grid">
            <div class="menu-item">
                <h2> Manage Courses</h2>
                <p>Add, edit, or remove courses from the system. Manage course details, requirements, and intake limits.</p>
                <a href="manage-courses.php">Manage Courses</a>
            </div>
            
            <div class="menu-item">
                <h2> Review Applications</h2>
                <p>Review and process student applications. Approve, reject, or request additional information.</p>
                <a href="approve.php">Review Applications</a>
            </div>
            
            <div class="menu-item">
                <h2> Export Data</h2>
                <p>Export application data, reports, and statistics for analysis and record keeping.</p>
                <a href="export.php">Export Data</a>
            </div>
            
            <div class="menu-item">
                <h2> Contact Messages</h2>
                <p>View and manage contact form submissions from users. Reply to inquiries and manage communications.</p>
                <a href="view_messages.php">View Messages</a>
            </div>
            
            <div class="menu-item">
                <h2> User Management</h2>
                <p>Manage user accounts, view user profiles, and handle account-related issues.</p>
                <a href="manage-users.php">Manage Users</a>
            </div>
        </div>
        
        <div style="margin-top: 40px; text-align: center;">
            <a href="../auth/logout.php" style="background: #e74c3c; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px;">Logout</a>
        </div>
    </div>
</body>
</html>