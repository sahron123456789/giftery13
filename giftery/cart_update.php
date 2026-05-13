<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false]); exit;
}

$cart_id = (int)$_POST['cart_id'];
$quantity = max(1, (int)$_POST['quantity']);

mysqli_query($conn, "UPDATE cart SET quantity=$quantity WHERE id=$cart_id AND customer_id={$_SESSION['customer_id']}");
echo json_encode(['success' => true]);
?>
