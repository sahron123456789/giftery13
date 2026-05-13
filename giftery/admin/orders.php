<?php
$page_title = 'Orders';
require_once 'header.php';

// Update order status
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['update_status']);
    $allowed = ['pending', 'accepted', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed)) {
        $delivery = $status == 'delivered' ? ", delivery_status='Delivered', payment_status='paid'" : ", delivery_status='$status'";
        mysqli_query($conn, "UPDATE orders SET status='$status' $delivery WHERE id=$id");
        $_SESSION['success'] = "Order #$id updated to $status";
    }
    redirect('orders.php');
}

$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$where = $status_filter ? "WHERE o.status='$status_filter'" : '';
$orders = mysqli_query($conn, "SELECT o.*, c.full_name, c.email, c.phone FROM orders o JOIN customers c ON o.customer_id=c.id $where ORDER BY o.created_at DESC");
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0">Orders</h5>
        <div>
            <a href="orders.php" class="btn btn-sm <?php echo !$status_filter ? 'btn-primary' : 'btn-outline-secondary'; ?>">All</a>
            <a href="orders.php?status=pending" class="btn btn-sm <?php echo $status_filter == 'pending' ? 'btn-primary' : 'btn-outline-secondary'; ?>">Pending</a>
            <a href="orders.php?status=accepted" class="btn btn-sm <?php echo $status_filter == 'accepted' ? 'btn-primary' : 'btn-outline-secondary'; ?>">Accepted</a>
            <a href="orders.php?status=delivered" class="btn btn-sm <?php echo $status_filter == 'delivered' ? 'btn-primary' : 'btn-outline-secondary'; ?>">Delivered</a>
            <a href="orders.php?status=cancelled" class="btn btn-sm <?php echo $status_filter == 'cancelled' ? 'btn-primary' : 'btn-outline-secondary'; ?>">Cancelled</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>#</th><th>Customer</th><th>Contact</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while ($o = mysqli_fetch_assoc($orders)):
                    $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$o['id']}");
                ?>
                <tr>
                    <td><strong>#<?php echo $o['id']; ?></strong></td>
                    <td><?php echo $o['full_name']; ?></td>
                    <td><small><?php echo $o['email']; ?><br><?php echo $o['phone']; ?></small></td>
                    <td><?php echo formatPrice($o['grand_total']); ?></td>
                    <td><span class="badge bg-info"><?php echo strtoupper($o['payment_method']); ?></span><br><small><?php echo getStatusBadge($o['payment_status']); ?></small></td>
                    <td><?php echo getStatusBadge($o['status']); ?></td>
                    <td><small><?php echo date('d M Y', strtotime($o['created_at'])); ?></small></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Action</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="?update_status=accepted&id=<?php echo $o['id']; ?>">Accept</a></li>
                                <li><a class="dropdown-item" href="?update_status=shipped&id=<?php echo $o['id']; ?>">Mark Shipped</a></li>
                                <li><a class="dropdown-item" href="?update_status=delivered&id=<?php echo $o['id']; ?>">Mark Delivered</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="?update_status=cancelled&id=<?php echo $o['id']; ?>">Cancel Order</a></li>
                            </ul>
                        </div>
                        <button class="btn btn-sm btn-outline-info mt-1" data-bs-toggle="modal" data-bs-target="#orderItems<?php echo $o['id']; ?>">Items</button>
                    </td>
                </tr>
                <!-- Items Modal -->
                <div class="modal fade" id="orderItems<?php echo $o['id']; ?>" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content">
                        <div class="modal-header"><h5>Order #<?php echo $o['id']; ?> - Items</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body">
                            <p><strong>Delivery:</strong> <?php echo $o['delivery_address']; ?>, <?php echo $o['delivery_city']; ?></p>
                            <table class="table table-sm">
                                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                <tbody>
                                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                    <tr><td><?php echo $item['product_name']; ?></td><td><?php echo $item['quantity']; ?></td><td><?php echo formatPrice($item['price']); ?></td><td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td></tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <hr>
                            <div class="d-flex justify-content-between"><span>Subtotal:</span><strong><?php echo formatPrice($o['total_amount']); ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Tax:</span><strong><?php echo formatPrice($o['tax']); ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Grand Total:</span><strong class="text-primary"><?php echo formatPrice($o['grand_total']); ?></strong></div>
                        </div>
                    </div></div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'footer.php'; ?>
