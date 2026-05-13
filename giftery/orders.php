<?php
$page_title = 'My Orders';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to view orders';
    redirect('login.php');
}

$customer_id = $_SESSION['customer_id'];

// Handle cancellation
if (isset($_GET['cancel']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$id AND customer_id=$customer_id AND status='pending'"));
    if ($order) {
        mysqli_query($conn, "UPDATE orders SET status='cancelled', delivery_status='Cancelled' WHERE id=$id");
        // Restore stock
        $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$id");
        while ($item = mysqli_fetch_assoc($items)) {
            if ($item['product_id']) {
                mysqli_query($conn, "UPDATE products SET stock = stock + {$item['quantity']} WHERE id={$item['product_id']}");
            }
        }
        $_SESSION['success'] = "Order #$id has been cancelled";
    } else {
        $_SESSION['error'] = 'Order cannot be cancelled';
    }
    redirect('orders.php');
}

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE customer_id=$customer_id ORDER BY created_at DESC");

require_once 'includes/header.php';
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">My Orders</h2>
        <a href="shop.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Shop More</a>
    </div>

    <?php if (mysqli_num_rows($orders) == 0): ?>
    <div class="empty-state">
        <i class="bi bi-box-seam"></i>
        <h4>No orders yet</h4>
        <p class="text-muted">Start shopping to place your first order</p>
        <a href="shop.php" class="btn btn-primary">Shop Now</a>
    </div>
    <?php else: ?>
    <div class="row">
        <?php while ($order = mysqli_fetch_assoc($orders)):
            $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$order['id']}");
        ?>
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Order #<?php echo $order['id']; ?></strong>
                        <span class="text-muted ms-2">| <?php echo date('d M Y h:i A', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div>
                        <?php echo getStatusBadge($order['status']); ?>
                        <span class="badge bg-info ms-1"><?php echo strtoupper($order['payment_method']); ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                <tbody>
                                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                    <tr>
                                        <td><?php echo $item['product_name']; ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><?php echo formatPrice($item['price']); ?></td>
                                        <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4 border-start">
                            <p class="mb-1"><strong>Delivery:</strong><br><small><?php echo $order['delivery_address']; ?>, <?php echo $order['delivery_city']; ?></small></p>
                            <p class="mb-1"><strong>Payment:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Tax:</span>
                                <strong><?php echo formatPrice($order['tax']); ?></strong>
                            </div>
                            <?php if ($order['discount'] > 0): ?>
                            <div class="d-flex justify-content-between">
                                <span>Discount:</span>
                                <strong class="text-danger">-<?php echo formatPrice($order['discount']); ?></strong>
                            </div>
                            <?php endif; ?>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="h6">Total:</span>
                                <span class="h6 text-primary"><?php echo formatPrice($order['grand_total']); ?></span>
                            </div>
                            <div class="d-grid gap-1 mt-2">
                                <a href="generate_pdf.php?type=order&id=<?php echo $order['id']; ?>" class="btn btn-outline-danger btn-sm" target="_blank">
                                    <i class="bi bi-file-pdf"></i> Download PDF
                                </a>
                                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode("Order #{$order['id']} - " . SITE_NAME . "\nTotal: Rs " . number_format($order['grand_total'], 2) . "\nStatus: {$order['status']}\n\nThank you for shopping with us!"); ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-whatsapp"></i> Share on WhatsApp
                                </a>
                                <?php if ($order['status'] == 'pending'): ?>
                                <a href="?cancel=1&id=<?php echo $order['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Cancel this order?')">
                                    <i class="bi bi-x-circle"></i> Cancel Order
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
