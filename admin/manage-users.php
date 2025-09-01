<?php
require '../includes/auth.php';
require '../config/db.php';
requireAdmin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user'])) {
        $id = (int)$_POST['user_id'];
        if ($id > 0) {
            $stmt = mysqli_prepare($connection, "DELETE FROM users WHERE user_id = ? AND role <> 'admin'");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'i', $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $message = 'User deleted successfully.';
            } else {
                $message = 'System error deleting user.';
            }
        }
    }

    if (isset($_POST['update_role'])) {
        $id = (int)$_POST['user_id'];
        $role = $_POST['role'] === 'admin' ? 'admin' : 'applicant';
        $stmt = mysqli_prepare($connection, "UPDATE users SET role = ? WHERE user_id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'si', $role, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $message = 'Role updated.';
        } else {
            $message = 'System error updating role.';
        }
    }
}

$users = [];
$result = mysqli_query($connection, "SELECT user_id, first_name, surname, email, role, is_verified FROM users ORDER BY created_at DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) { $users[] = $row; }
    mysqli_free_result($result);
}
?>
<?php include '../includes/header.php'; ?>
<main>
    <h1 style="text-align:center; margin-bottom:20px;">Manage Users</h1>
    <?php if ($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <div style="max-width:1200px; margin:0 auto;">
        <div class="table-wrap">
            <table class="program-table" style="width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden;">
                <thead>
                    <tr>
                        <th style="background:#1e6fd9;color:#fff;">S/N</th>
                        <th style="background:#1e6fd9;color:#fff;">Name</th>
                        <th style="background:#1e6fd9;color:#fff;">Email</th>
                        <th style="background:#1e6fd9;color:#fff;">Role</th>
                        <th style="background:#1e6fd9;color:#fff;">Verified</th>
                        <th style="background:#1e6fd9;color:#fff;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users): $i=1; foreach ($users as $u): ?>
                    <tr>
                        <td style="border:1px solid #d8e1ee; padding:12px; text-align:center;"><?= $i++ ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($u['first_name'].' '.$u['surname']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($u['email']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">
                            <form method="POST" style="display:flex; gap:8px; align-items:center;">
                                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                <select name="role">
                                    <option value="applicant" <?= $u['role']==='applicant'?'selected':''; ?>>Applicant</option>
                                    <option value="admin" <?= $u['role']==='admin'?'selected':''; ?>>Admin</option>
                                </select>
                                <button type="submit" name="update_role">Save</button>
                            </form>
                        </td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= $u['is_verified'] ? 'Yes' : 'No' ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">
                            <form method="POST" onsubmit="return confirm('Delete this user? Admins cannot be deleted.')" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                <button type="submit" name="delete_user" <?= $u['role']==='admin'?'disabled':''; ?>>Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6" style="text-align:center; color:#7f8c8d; padding:14px;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<style>
.alert { padding:12px; margin:15px 0; border-radius:4px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
table.program-table thead th { text-transform:uppercase; letter-spacing:.5px; }
table.program-table tbody tr:nth-child(even) td { background:#f8fbff; }
table.program-table tbody tr:hover td { background:#eef6ff; }
</style>
<?php include '../includes/footer.php'; ?>


