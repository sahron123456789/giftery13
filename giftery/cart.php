<?php
$page_title = 'Shopping Cart';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to view your cart';
    redirect('login.php');
}

$customer_id = $_SESSION['customer_id'];
$cart_items = mysqli_query($conn, "SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id=p.id WHERE c.customer_id=$customer_id");
$total = 0;

require_once 'includes/header.php';
?>
<div class="container py-4">
    <h2 class="section-title">Shopping Cart</h2>
    <?php if (mysqli_num_rows($cart_items) == 0): ?>
    <div class="empty-state">
        <i class="bi bi-cart-x"></i>
        <h4>Your cart is empty</h4>
        <p class="text-muted">Browse our shop to add items to your cart</p>
        <a href="shop.php" class="btn btn-primary">Start Shopping</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <?php while ($item = mysqli_fetch_assoc($cart_items)):
                $item_total = ($item['sale_price'] ?? $item['price']) * $item['quantity'];
                $total += $item_total;
            ?>
            <div class="cart-item d-flex align-items-center gap-3">
                <img src="<?php echo productImageSmall($item['image']); ?>" alt="<?php echo $item['name']; ?>">
                <div class="flex-grow-1">
                    <h6 class="mb-1"><?php echo $item['name']; ?></h6>
                    <p class="text-muted mb-1"><?php echo formatPrice($item['sale_price'] ?? $item['price']); ?> each</p>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" class="qty-input" data-cart-id="<?php echo $item['cart_id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                        <button class="btn btn-sm btn-outline-danger" onclick="removeCartItem(<?php echo $item['cart_id']; ?>)"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="text-end">
                    <strong><?php echo formatPrice($item_total); ?></strong>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="col-lg-4">
            <div class="checkout-summary">
                <h5>Order Summary</h5>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong><?php echo formatPrice($total); ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <strong class="text-success">Free</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="h5">Total</span>
                    <span class="h5 text-primary"><?php echo formatPrice($total); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary w-100 btn-lg">Proceed to Checkout</a>
                <a href="shop.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
