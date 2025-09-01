<?php
require '../includes/auth.php'; 
require '../config/db.php';
requireAdmin(); 

// Handle application approval/rejection
if (isset($_GET['id']) && isset($_GET['action']) && isset($_GET['token'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    $token = $_GET['token'];
    
    // Verify CSRF token
    if ($token !== $_SESSION['csrf_token']) {
        die("Invalid request. Security token mismatch.");
    }
    
    if (in_array($action, ['approved', 'rejected'])) {
        $stmt = mysqli_prepare($connection, "UPDATE applications SET status=? WHERE app_id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $action, $id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_message'] = "Application " . ucfirst($action) . " successfully!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Error updating application: " . mysqli_stmt_error($stmt);
                $_SESSION['flash_type'] = "error";
            }
            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['flash_message'] = "Database error: " . mysqli_error($connection);
            $_SESSION['flash_type'] = "error";
        }
        header("Location: approve.php");
        exit;
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review Applications - Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .application-card {
            border: 1px solid #ddd;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            background: #fafafa;
        }
        .application-card:hover {
            background: #f0f0f0;
        }
        .btn {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn-approve {
            background: #27ae60;
            color: white;
        }
        .btn-reject {
            background: #e74c3c;
            color: white;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Applications Pending Review</h2>
        
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert <?php echo $_SESSION['flash_type']; ?>">
                <?php echo htmlspecialchars($_SESSION['flash_message']); ?>
            </div>
            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
        <?php endif; ?>
        
        <?php
        $stmt = mysqli_prepare($connection, "SELECT a.*, u.name, c.name as course_name FROM applications a JOIN users u ON a.user_id = u.user_id JOIN courses c ON a.course_id = c.course_id WHERE a.status='submitted' ORDER BY a.created_at DESC");
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
                while ($app = mysqli_fetch_assoc($result)) {
                    echo "<div class='application-card'>";
                    echo "<h3>{$app['first_name']} {$app['last_name']}</h3>";
                    echo "<p><strong>Phone:</strong> {$app['phone']}</p>";
                    echo "<p><strong>Course:</strong> {$app['course_name']}</p>";
                    echo "<p><strong>Applied:</strong> " . date('M j, Y', strtotime($app['created_at'])) . "</p>";
                    
                    $approveUrl = "approve.php?id={$app['app_id']}&action=approved&token={$_SESSION['csrf_token']}";
                    $rejectUrl = "approve.php?id={$app['app_id']}&action=rejected&token={$_SESSION['csrf_token']}";
                    
                    echo "<div style='margin-top: 15px;'>";
                    echo "<a href='$approveUrl' class='btn btn-approve' onclick='return confirm(\"Are you sure you want to approve this application?\")'>Approve</a>";
                    echo "<a href='$rejectUrl' class='btn btn-reject' onclick='return confirm(\"Are you sure you want to reject this application?\")'>Reject</a>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='text-align: center; color: #7f8c8d;'>No applications pending review.</p>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<div class='alert error'>Database error: " . mysqli_error($connection) . "</div>";
        }
        ?>
    </div>
</body>
</html>
