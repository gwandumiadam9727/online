<?php
require '../includes/auth.php';
require '../config/db.php';
requireAdmin();

$message = '';
$messageType = '';

// Handle admin reply
if (isset($_POST['send_reply'])) {
    $messageId = (int)($_POST['message_id'] ?? 0);
    $reply = trim($_POST['reply'] ?? '');
    
    if ($messageId > 0 && $reply !== '') {
        // Get user email from contact message
        $stmt = mysqli_prepare($connection, "SELECT email FROM contact_messages WHERE message_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $messageId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $contactMsg = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        
        if ($contactMsg) {
            // Find user by email
            $stmt = mysqli_prepare($connection, "SELECT user_id FROM users WHERE email = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, 's', $contactMsg['email']);
            mysqli_stmt_execute($stmt);
            $userResult = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($userResult);
            mysqli_stmt_close($stmt);
            
            $userId = $user ? (int)$user['user_id'] : null;
            
            // Insert reply
            $stmt = mysqli_prepare($connection, "INSERT INTO admin_replies (message_id, user_id, reply_text, admin_id, created_at) VALUES (?, ?, ?, ?, NOW())");
            if ($stmt) {
                $adminId = $_SESSION['user_id'];
                mysqli_stmt_bind_param($stmt, 'iisi', $messageId, $userId, $reply, $adminId);
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Reply sent successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Failed to send reply: " . mysqli_error($connection);
                    $messageType = 'error';
                }
                mysqli_stmt_close($stmt);
            } else {
                $message = "System error. Please try again.";
                $messageType = 'error';
            }
        } else {
            $message = "Message not found.";
            $messageType = 'error';
        }
    } else {
        $message = "Please enter a reply message.";
        $messageType = 'error';
    }
}

// Handle message deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $message_id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($connection, "DELETE FROM contact_messages WHERE message_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $message_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = "Message deleted successfully!";
            $messageType = 'success';
        } else {
            $message = "Failed to delete message.";
            $messageType = 'error';
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "System error. Please try again later.";
        $messageType = 'error';
    }
}

// Fetch all contact messages
$messages = [];
$result = mysqli_query($connection, "SELECT * FROM contact_messages ORDER BY created_at DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $messages[] = $row;
    }
    mysqli_free_result($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contact Messages - Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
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
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 30px;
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
        .message-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .sender-info h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.2em;
        }
        .sender-info p {
            margin: 5px 0 0 0;
            color: #6c757d;
            font-size: 0.9em;
        }
        .message-meta {
            text-align: right;
            color: #6c757d;
            font-size: 0.9em;
        }
        .subject {
            font-weight: bold;
            color: #495057;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        .message-content {
            color: #495057;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .message-actions {
            display: flex;
            gap: 13px;
            padding: 7px;
            justify-content: flex-end;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
            transition: background 0.3s ease;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #f93b4eff;
        }
        .btn-secondary {
            background: #3ea057ff;
            color: white;
        }
        .btn-secondary:hover {
            background: #19e0cfff;
        }
        .no-messages {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
        .back-link {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 25px;
            transition: background 0.3s ease;
        }
        .back-link:hover {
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
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .reply-form {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        .reply-form input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        .reply-form button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        .reply-form button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link"> Back to Dashboard</a>
        
        <h1> Contact Messages</h1>
        
        <?php if ($message): ?>
            <div class="alert <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($messages); ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($messages, function($m) { return strtotime($m['created_at']) > strtotime('-24 hours'); })); ?></div>
                <div class="stat-label">Last 24 Hours</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($messages, function($m) { return strtotime($m['created_at']) > strtotime('-7 days'); })); ?></div>
                <div class="stat-label">Last 7 Days</div>
            </div>
        </div>
        
        <?php if (empty($messages)): ?>
            <div class="no-messages">
                <h3>No messages yet</h3>
                <p>Contact messages from users will appear here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="message-card">
                    <div class="message-header">
                        <div class="sender-info">
                            <h3><?php echo htmlspecialchars($msg['name']); ?></h3>
                            <p><?php echo htmlspecialchars($msg['email']); ?></p>
                        </div>
                        <div class="message-meta">
                            <div><?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?></div>
                            <div>Subject: <?php echo htmlspecialchars($msg['subject']); ?></div>
                        </div>
                    </div>
                    
                    <div class="subject">
                        <?php echo htmlspecialchars($msg['subject']); ?>
                    </div>
                    
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                    </div>
                    
                    <div class="reply-form">
                        <form method="POST">
                            <input type="hidden" name="message_id" value="<?php echo $msg['message_id']; ?>">
                            <input type="text" name="reply" placeholder="Type your reply message here..." required>
                            <button type="submit" name="send_reply">Send Reply</button>
                        </form>
                    </div>
                    
                    <div class="message-actions">
                        <a href="?delete=<?php echo $msg['message_id']; ?>" class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this message?')">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
