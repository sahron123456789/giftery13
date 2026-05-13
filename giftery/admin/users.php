<?php
$page_title = 'Staff Users';
require_once 'header.php';

if ($user['role'] != 'admin') {
    $_SESSION['error'] = 'Only admin can manage users';
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'Username or email already exists';
    } else {
        mysqli_query($conn, "INSERT INTO users (username, email, password, full_name, role) VALUES ('$username', '$email', '$password', '$full_name', '$role')");
        $_SESSION['success'] = 'User added successfully';
    }
    redirect('users.php');
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role, full_name");
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0">Manage Staff</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal"><i class="bi bi-plus"></i> Add User</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
            <tbody>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><strong><?php echo $u['username']; ?></strong></td>
                    <td><?php echo $u['full_name']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><span class="badge bg-<?php echo $u['role'] == 'admin' ? 'danger' : 'info'; ?>"><?php echo ucfirst($u['role']); ?></span></td>
                    <td><small><?php echo date('d M Y', strtotime($u['created_at'])); ?></small></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5>Add Staff User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="add_user" value="1">
                <div class="mb-3"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
                <div class="mb-3"><label class="form-label">Role *</label>
                    <select name="role" class="form-select">
                        <option value="staff">Staff</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add User</button>
            </div>
        </form>
    </div></div>
</div>
<?php require_once 'footer.php'; ?>
