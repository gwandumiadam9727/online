<?php
require '../includes/auth.php';
require '../config/db.php';
requireAdmin();

$message = '';

if (isset($_POST['export_applications'])) {
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="applications_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add CSV headers
    fputcsv($output, array('Application ID', 'User Name', 'First Name', 'Last Name', 'Phone', 'Course ID', 'Status', 'Submitted Date'));
    
    // Get applications data
    $query = "SELECT a.app_id, u.name as user_name, a.first_name, a.last_name, a.phone, a.course_id, a.status, a.submitted_at 
              FROM applications a 
              JOIN users u ON a.user_id = u.user_id 
              ORDER BY a.submitted_at DESC";
    
    $result = mysqli_query($connection, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['app_id'],
            $row['user_name'],
            $row['first_name'],
            $row['last_name'],
            $row['phone'],
            $row['course_id'],
            $row['status'],
            $row['submitted_at']
        ));
    }
    
    fclose($output);
    exit;
}

if (isset($_POST['export_courses'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="courses_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    fputcsv($output, array('Course ID', 'Name', 'Code', 'Duration', 'Faculty', 'Intake Limit'));
    
    $query = "SELECT course_id, name, code, duration, faculty, intake_limit FROM courses ORDER BY name";
    $result = mysqli_query($connection, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['course_id'],
            $row['name'],
            $row['code'],
            $row['duration'],
            $row['faculty'],
            $row['intake_limit']
        ));
    }
    
    fclose($output);
    exit;
}

if (isset($_POST['export_users'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="users_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');

    // CSV headers - include all known user fields
    fputcsv($output, array('User ID','First Name','Middle Name','Surname','Index Number','Email','Role','Verified','Created At'));

    $query = "SELECT user_id, first_name, IFNULL(middle_name,'') AS middle_name, surname, IFNULL(index_number,'') AS index_number, email, IFNULL(role,'') AS role, IFNULL(is_verified,0) AS is_verified, IFNULL(created_at,'') AS created_at FROM users ORDER BY created_at DESC";
    $result = mysqli_query($connection, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['user_id'],
            $row['first_name'],
            $row['middle_name'],
            $row['surname'],
            $row['index_number'],
            $row['email'],
            $row['role'],
            $row['is_verified'] ? 'Yes' : 'No',
            $row['created_at']
        ));
    }

    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data - Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .export-section {
            background: #ecf0f1;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #3498db;
        }
        .export-section h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        .export-section p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        .export-btn {
            background: #27ae60;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }
        .export-btn:hover {
            background: #229954;
        }
        .back-link {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .back-link:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Export Data</h1>
        
        <div class="export-section">
            <h3> Applications Data</h3>
            <p>Export all application data including user information, course details, and application status.</p>
            <form method="POST">
                <button type="submit" name="export_applications" class="export-btn"> Export Applications (EXCEL)</button>
            </form>
        </div>
        
        <div class="export-section">
            <h3> Courses Data</h3>
            <p>Export course information including names, codes, duration, faculty, and intake limits.</p>
            <form method="POST">
                <button type="submit" name="export_courses" class="export-btn"> Export Courses (EXCEL)</button>
            </form>
        </div>

        <div class="export-section">
            <h3> Users Data</h3>
            <p>Export users with full details as entered during registration.</p>
            <form method="POST">
                <button type="submit" name="export_users" class="export-btn"> Export Users (EXCEL)</button>
            </form>
        </div>
        
        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>