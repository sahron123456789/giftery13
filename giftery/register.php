<?php
$page_title = 'Register';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['customer_id'])) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM customers WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'Email already registered';
        redirect('register.php');
    }

    mysqli_query($conn, "INSERT INTO customers (full_name, email, phone, password) VALUES ('$full_name', '$email', '$phone', '$password')");
    $customer_id = mysqli_insert_id($conn);
    $_SESSION['customer_id'] = $customer_id;
    $_SESSION['customer_name'] = $full_name;
    $_SESSION['success'] = 'Registration successful! Welcome to ' . SITE_NAME;
    redirect('index.php');
}

require_once 'includes/header.php';
?>
<div class="container">
    <div class="auth-container">
        <h3 class="text-center mb-4"><i class="bi bi-person-plus"></i> Create Account</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
