<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$customer_id = $_SESSION['customer_id'];
$product_id = (int)$_POST['product_id'];
$quantity = max(1, (int)($_POST['quantity'] ?? 1));

// Check stock
$p = mysqli_query($conn, "SELECT stock FROM products WHERE id=$product_id AND status='active'");
if (mysqli_num_rows($p) == 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}
$prod = mysqli_fetch_assoc($p);

// Check if already in cart
$existing = mysqli_query($conn, "SELECT id, quantity FROM cart WHERE customer_id=$customer_id AND product_id=$product_id");
if (mysqli_num_rows($existing) > 0) {
    $cart = mysqli_fetch_assoc($existing);
    $new_qty = $cart['quantity'] + $quantity;
    if ($new_qty > $prod['stock']) $new_qty = $prod['stock'];
    mysqli_query($conn, "UPDATE cart SET quantity=$new_qty WHERE id={$cart['id']}");
} else {
    if ($quantity > $prod['stock']) $quantity = $prod['stock'];
    mysqli_query($conn, "INSERT INTO cart (customer_id, product_id, quantity) VALUES ($customer_id, $product_id, $quantity)");
}

echo json_encode(['success' => true, 'message' => 'Added to cart']);
?>
