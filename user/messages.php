<?php
require '../includes/auth.php';
require '../config/db.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Handle message deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $replyId = (int)$_GET['delete'];
    
    // Verify the message belongs to this user before deleting
    $stmt = mysqli_prepare($connection, "DELETE FROM admin_replies WHERE reply_id = ? AND user_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $replyId, $userId);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['notification'] = [
                'message' => 'Message deleted successfully! 🗑️',
                'type' => 'success'
            ];
        } else {
            $_SESSION['notification'] = [
                'message' => 'Failed to delete message. Please try again. ❌',
                'type' => 'error'
            ];
        }
        mysqli_stmt_close($stmt);
    }
    
    // Redirect to refresh the page
    header('Location: messages.php');
    exit;
}

// Fetch replies sent to this user
$replies = [];
$stmt = mysqli_prepare($connection, "SELECT r.reply_id, r.reply_text, r.created_at, a.name AS admin_name FROM admin_replies r LEFT JOIN users a ON r.admin_id = a.user_id WHERE r.user_id = ? ORDER BY r.created_at DESC");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$rs = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($rs)) { $replies[] = $row; }
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:20px; }
        .container { max-width:900px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top:0; color:#2c3e50; }
        .reply { border:1px solid #e1e5ee; border-radius:8px; padding:12px; margin-bottom:12px; background:#fafcff; position: relative; }
        .meta { color:#6b7a90; font-size:0.9em; margin-bottom:6px; }
        .content { margin:8px 0; }
        .delete-btn { 
            position: absolute; 
            top: 10px; 
            right: 10px; 
            background: #dc3545; 
            color: white; 
            border: none; 
            padding: 5px 10px; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 12px;
        }
        .delete-btn:hover { background: #c82333; }
        
        /* Floating Notification Box */
        .notification-box {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            font-size: 14px;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            animation: bounceIn 0.6s ease-out, float 3s ease-in-out infinite;
            max-width: 300px;
            word-wrap: break-word;
        }
        
        .notification-box.success {
            background: linear-gradient(135deg, #28a745, #20c997);
            border-left: 5px solid #155724;
        }
        
        .notification-box.error {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            border-left: 5px solid #721c24;
        }
        
        .notification-box.info {
            background: linear-gradient(135deg, #17a2b8, #6f42c1);
            border-left: 5px solid #0c5460;
        }
        
        /* Bouncing Animation */
        @keyframes bounceIn {
            0% {
                transform: scale(0.3) translateY(-100px);
                opacity: 0;
            }
            50% {
                transform: scale(1.05) translateY(0);
                opacity: 0.8;
            }
            70% {
                transform: scale(0.9) translateY(0);
                opacity: 0.9;
            }
            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        /* Fade Out Animation */
        .notification-box.fade-out {
            animation: fadeOut 0.5s ease-in forwards;
        }
        
        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-20px) scale(0.9);
            }
        }
        
        /* Close Button */
        .notification-close {
            position: absolute;
            top: 5px;
            right: 10px;
            background: rgba(255,255,255,0.3);
            border: none;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
            font-size: 12px;
            line-height: 1;
        }
        
        .notification-close:hover {
            background: rgba(255,255,255,0.5);
        }
    </style>
    <link rel="icon" type="image/x-icon" href="../assets/images/icon.png">
</head>
<body>
    <div class="container">
        <h2>Admin Messages</h2>
        
        <?php if (!$replies): ?>
            <p>No messages from admin yet.</p>
        <?php else: foreach ($replies as $r): ?>
            <div class="reply">
                <button class="delete-btn" onclick="if(confirm('Are you sure you want to delete this message?')) window.location.href='?delete=<?= $r['reply_id'] ?>'">DELETE</button>
                <div class="meta">
                    From: <?= htmlspecialchars(($r['admin_name'] ?? '') . ' Admin') ?> · Sent: <?= date('F j, Y g:i A', strtotime($r['created_at'])) ?>
                </div>
                <div class="content"><?= nl2br(htmlspecialchars($r['reply_text'])) ?></div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <script>
        // Custom Notification System
        function showNotification(message, type = 'info', duration = 5000) {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.notification-box');
            existingNotifications.forEach(notification => notification.remove());
            
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification-box ${type}`;
            notification.innerHTML = `
                <button class="notification-close" onclick="this.parentElement.remove()">×</button>
                <div>${message}</div>
            `;
            
            // Add to body
            document.body.appendChild(notification);
            
            // Auto remove after duration
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.classList.add('fade-out');
                    setTimeout(() => {
                        if (notification.parentElement) {
                            notification.remove();
                        }
                    }, 500);
                }
            }, duration);
        }
        
        // Show welcome message
        document.addEventListener('DOMContentLoaded', function() {
            showNotification('Welcome to Admin Messages! 📬', 'info', 3000);
            
            // Check for session notifications
            <?php if (isset($_SESSION['notification'])): ?>
                showNotification('<?= addslashes($_SESSION['notification']['message']) ?>', '<?= $_SESSION['notification']['type'] ?>', 4000);
                <?php unset($_SESSION['notification']); ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>


