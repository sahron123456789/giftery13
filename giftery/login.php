<?php
$page_title = 'Login';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['customer_id'])) redirect('index.php');
if (isset($_SESSION['user_id'])) redirect('admin/index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check admin users table first (login by username or email)
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$input' OR email='$input'");
    if (mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['success'] = 'Welcome, ' . $user['full_name'] . '!';
            redirect('admin/index.php');
        }
    }

    // Check customers table
    $q = mysqli_query($conn, "SELECT * FROM customers WHERE email='$input'");
    if (mysqli_num_rows($q) == 1) {
        $customer = mysqli_fetch_assoc($q);
        if (password_verify($password, $customer['password'])) {
            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['full_name'];
            $_SESSION['customer_email'] = $customer['email'];
            $_SESSION['success'] = 'Welcome back, ' . $customer['full_name'] . '!';
            redirect('index.php');
        }
    }
    $_SESSION['error'] = 'Invalid email or password';
    redirect('login.php');
}

require_once 'includes/header.php';
?>
<div class="container">
    <div class="auth-container">
        <h3 class="text-center mb-4"><i class="bi bi-person-circle"></i> Login</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email or Username</label>
                <input type="text" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
