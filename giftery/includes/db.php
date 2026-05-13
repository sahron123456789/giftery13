<?php
// Database connection - included via config.php
// $conn is already available from config.php
// Use: global $conn; inside functions

function test_db_connection() {
    global $conn;
    return $conn && mysqli_ping($conn);
}
?>
