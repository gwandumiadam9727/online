<?php
// Start session and connect to DB
session_start();
require '../config/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch latest application
$sql = "
    SELECT a.*, c.name as course_name 
    FROM applications a 
    LEFT JOIN courses c ON a.course_id = c.course_id 
    WHERE a.user_id = ? 
    ORDER BY a.created_at DESC 
    LIMIT 1
";




$stmt = mysqli_prepare($connection, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $application = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
} else {
    $application = null;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application Status</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main>
    <h2>📋 Application Status</h2>

    <?php if ($application): ?>
        <div class="application-status">
            <p><strong>Name:</strong> <?= htmlspecialchars($application['first_name'] . ' ' . $application['last_name']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($application['phone']) ?></p>
            <p><strong>Course:</strong> <?= htmlspecialchars($application['course_name'] ?? 'Not selected') ?></p>
            <p><strong>Status:</strong> 
                <?php
                $status = $application['status'];
                $status_badge = '';
                switch ($status) {
                    case 'draft':
                        $status_badge = '<span class="badge-draft">Draft</span>';
                        break;
                    case 'submitted':
                        $status_badge = '<span class="badge-submitted">Submitted</span>';
                        break;
                    case 'under_review':
                        $status_badge = '<span class="badge-review">Under Review</span>';
                        break;
                    case 'approved':
                        $status_badge = '<span class="badge-approved">Approved</span>';
                        break;
                    case 'rejected':
                        $status_badge = '<span class="badge-rejected">Rejected</span>';
                        break;
                }
                echo $status_badge;
                ?>
            </p>
            <p><strong>Submitted At:</strong> 
                <?= $application['submitted_at'] ? date('F j, Y g:i A', strtotime($application['submitted_at'])) : 'Not yet submitted' ?>
            </p>
            
            <?php if ($application['status'] === 'draft'): ?>
                <p><a href="application.php" class="btn">✏️ Edit Application</a></p>
            <?php elseif ($application['status'] === 'rejected' && !empty($application['reason'])): ?>
                <p><strong>Reason:</strong> <?= htmlspecialchars($application['reason']) ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="alert">
            <p>⚠️ You have not started an application yet.</p>
            <p><a href="application.php">Start Application Now</a></p>
        </div>
    <?php endif; ?>
</main>

<style>
.application-status {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
    margin: 20px 0;
}
.application-status p {
    margin: 10px 0;
}
.badge-draft {
    background: #ffc107;
    color: #000;
    padding: 4px 8px;
    border-radius: 4px;
}
.badge-submitted {
    background: #17a2b8;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
}
.badge-review {
    background: #6f42c1;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
}
.badge-approved {
    background: #28a745;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
}
.badge-rejected {
    background: #dc3545;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
}
.btn {
    display: inline-block;
    padding: 10px 15px;
    background: #007BFF;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    margin-top: 10px;
}
.btn:hover {
    background: #0056b3;
}
.alert {
    background: #fff3cd;
    color: #856404;
    padding: 15px;
    border-radius: 4px;
    border: 1px solid #ffeaa7;
}
</style>

</main>
</body>
</html>