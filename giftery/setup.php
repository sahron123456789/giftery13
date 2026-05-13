<?php
// Database Setup Script - Run this once to initialize the database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giftery - Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding:40px;background:#f5f5f5;}.card{max-width:600px;margin:auto;padding:30px;border-radius:12px;}</style>
</head>
<body>
<div class="card">
    <h3 class="text-center"><i class="bi bi-gift-fill"></i> Giftery - Installation</h3>
    <hr>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $host = $_POST['host'];
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        $dbname = $_POST['dbname'];

        // Connect without database
        $conn = @mysqli_connect($host, $user, $pass);
        if (!$conn) {
            echo '<div class="alert alert-danger">Connection failed: ' . mysqli_connect_error() . '</div>';
        } else {
            // Create database
            mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`");
            mysqli_select_db($conn, $dbname);

            // Run SQL
            $sql = file_get_contents('Gifts.sql');
            $queries = explode(';', $sql);
            $success = true;
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    if (!mysqli_query($conn, $query)) {
                        echo '<div class="alert alert-warning">Query error: ' . mysqli_error($conn) . '</div>';
                        $success = false;
                    }
                }
            }

            if ($success) {
                // Update config file
                $config = "<?php\nsession_start();\ndefine('DB_HOST', '$host');\ndefine('DB_USER', '$user');\ndefine('DB_PASS', '$pass');\ndefine('DB_NAME', '$dbname');\ndefine('SITE_NAME', 'Giftery');\ndefine('SITE_URL', 'http://localhost/giftery');\n\$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);\nif (!\$conn) { die(\"Connection failed: \" . mysqli_connect_error()); }\ndate_default_timezone_set('Asia/Kolkata');\n?>";
                file_put_contents('includes/config.php', $config);

                // Create admin user with password admin123
                $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
                mysqli_query($conn, "DELETE FROM users WHERE username='admin'");
                mysqli_query($conn, "INSERT INTO users (username, email, password, full_name, role) VALUES ('admin', 'admin@giftery.com', '$admin_hash', 'Admin User', 'admin')");

                echo '<div class="alert alert-success">';
                echo '<h5>Installation Complete!</h5>';
                echo '<p>Database created successfully.</p>';
                echo '<p><strong>Admin Login:</strong><br>URL: <a href="admin/login.php">admin/login.php</a><br>Username: admin<br>Password: admin123</p>';
                echo '<p><strong>Important:</strong> Delete this setup.php file after installation!</p>';
                echo '</div>';
                echo '<a href="index.php" class="btn btn-primary w-100">Go to Website</a>';
                exit;
            }
        }
    }
    ?>
    <form method="POST">
        <p>Enter your MySQL database details:</p>
        <div class="mb-3"><label class="form-label">Host</label><input type="text" name="host" class="form-control" value="localhost" required></div>
        <div class="mb-3"><label class="form-label">Username</label><input type="text" name="user" class="form-control" value="root" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="text" name="pass" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Database Name</label><input type="text" name="dbname" class="form-control" value="giftery" required></div>
        <button type="submit" class="btn btn-primary w-100">Install Database</button>
    </form>
    <hr>
    <p class="text-muted small">Or manually import <code>Gifts.sql</code> into phpMyAdmin.</p>
</div>
</body>
</html>
