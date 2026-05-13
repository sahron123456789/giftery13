<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false]); exit;
}

$cart_id = (int)$_POST['cart_id'];
mysqli_query($conn, "DELETE FROM cart WHERE id=$cart_id AND customer_id={$_SESSION['customer_id']}");
echo json_encode(['success' => true]);
?>
