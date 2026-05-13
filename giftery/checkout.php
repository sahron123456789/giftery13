<?php
$page_title = 'Checkout';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to checkout';
    redirect('login.php');
}

$customer_id = $_SESSION['customer_id'];
$cart_items = mysqli_query($conn, "SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id=p.id WHERE c.customer_id=$customer_id");

if (mysqli_num_rows($cart_items) == 0) {
    $_SESSION['error'] = 'Your cart is empty';
    redirect('cart.php');
}

$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE id=$customer_id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    // Calculate totals
    $subtotal = 0;
    $items_data = [];
    $cart_q = mysqli_query($conn, "SELECT c.*, p.name, p.price, p.sale_price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.customer_id=$customer_id");
    while ($c = mysqli_fetch_assoc($cart_q)) {
        $price = $c['sale_price'] ?? $c['price'];
        $subtotal += $price * $c['quantity'];
        $items_data[] = $c;
    }

    $discount = 0;
    $tax_percentage = 5;
    $tax = $subtotal * $tax_percentage / 100;
    $grand_total = $subtotal + $tax - $discount;

    mysqli_begin_transaction($conn);
    try {
        // Create order
        mysqli_query($conn, "INSERT INTO orders (customer_id, total_amount, discount, tax, grand_total, payment_method, delivery_address, delivery_city)
            VALUES ($customer_id, $subtotal, $discount, $tax, $grand_total, '$payment_method', '$address', '$city')");
        $order_id = mysqli_insert_id($conn);

        // Create order items and update stock
        foreach ($items_data as $item) {
            $price = $item['sale_price'] ?? $item['price'];
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES ($order_id, {$item['product_id']}, '{$item['name']}', {$item['quantity']}, $price)");
            mysqli_query($conn, "UPDATE products SET stock = stock - {$item['quantity']} WHERE id={$item['product_id']}");
            mysqli_query($conn, "INSERT INTO inventory_log (product_id, quantity_change, reason) VALUES ({$item['product_id']}, -{$item['quantity']}, 'Order #$order_id')");
        }

        // Generate bill
        $bill_no = 'BILL-' . time();
        mysqli_query($conn, "INSERT INTO billing (order_id, bill_number, subtotal, discount, tax_percentage, tax_amount, total) VALUES ($order_id, '$bill_no', $subtotal, $discount, $tax_percentage, $tax, $grand_total)");

        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE customer_id=$customer_id");

        mysqli_commit($conn);
        $_SESSION['success'] = 'Order placed successfully! Order #' . $order_id;
        redirect('orders.php');
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = 'Something went wrong. Please try again.';
        redirect('checkout.php');
    }
}

require_once 'includes/header.php';
?>
<div class="container py-4">
    <h2 class="section-title">Checkout</h2>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-4">
                <h4>Delivery Details</h4>
                <form method="POST" id="checkoutForm">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="<?php echo $customer['full_name']; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo $customer['email']; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" value="<?php echo $customer['phone']; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Delivery Address *</label>
                        <textarea name="address" class="form-control" rows="3" required><?php echo $customer['address']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control" value="<?php echo $customer['city']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cod">Cash on Delivery</option>
                            <option value="card">Card Payment</option>
                            <option value="online">Online Payment</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Place Order</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="checkout-summary">
                <h5>Order Summary</h5>
                <hr>
                <?php
                $subtotal = 0;
                mysqli_data_seek($cart_items, 0);
                while ($item = mysqli_fetch_assoc($cart_items)):
                    $price = $item['sale_price'] ?? $item['price'];
                    $item_total = $price * $item['quantity'];
                    $subtotal += $item_total;
                ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span>
                    <span><?php echo formatPrice($item_total); ?></span>
                </div>
                <?php endwhile; ?>
                <hr>
                <div class="d-flex justify-content-between"><span>Subtotal</span><strong><?php echo formatPrice($subtotal); ?></strong></div>
                <div class="d-flex justify-content-between"><span>Tax (5%)</span><strong><?php echo formatPrice($subtotal * 0.05); ?></strong></div>
                <div class="d-flex justify-content-between"><span>Shipping</span><strong class="text-success">Free</strong></div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h5">Total</span>
                    <span class="h5 text-primary"><?php echo formatPrice($subtotal + ($subtotal * 0.05)); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
