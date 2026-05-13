<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id={$_SESSION['user_id']}"));
if (!$user) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - Admin | <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="bi bi-gift-fill"></i> <?php echo SITE_NAME; ?></h3>
            <small>Admin Panel</small>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="products.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'products') !== false ? 'active' : ''; ?>">
                <i class="bi bi-box"></i> Products
            </a>
            <a href="categories.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'categories') !== false ? 'active' : ''; ?>">
                <i class="bi bi-tags"></i> Categories
            </a>
            <a href="orders.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'orders') !== false ? 'active' : ''; ?>">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <a href="customers.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'customers') !== false ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Customers
            </a>
            <a href="inventory.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'inventory') !== false ? 'active' : ''; ?>">
                <i class="bi bi-boxes"></i> Inventory
            </a>
            <a href="billing.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'billing') !== false ? 'active' : ''; ?>">
                <i class="bi bi-currency-rupee"></i> Billing
            </a>
            <a href="reports.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
            <a href="users.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'users') !== false ? 'active' : ''; ?>">
                <i class="bi bi-shield-lock"></i> Staff Users
            </a>
            <hr style="border-color:#2a2a4a;margin:10px 20px;">
            <a href="../index.php"><i class="bi bi-house"></i> View Site</a>
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <div>
                <button class="btn btn-outline-secondary btn-sm d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
                <h2><?php echo $page_title ?? 'Dashboard'; ?></h2>
            </div>
            <div class="user-info">
                <span><i class="bi bi-person-circle"></i> <?php echo $user['full_name']; ?></span>
                <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
            </div>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
