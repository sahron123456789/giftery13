<?php
$page_title = 'Dashboard';
require_once 'header.php';

$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled'"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];
$total_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(stock),0) as total FROM products"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='pending'"))['count'];
$low_stock = mysqli_query($conn, "SELECT * FROM products WHERE stock <= low_stock_threshold AND stock > 0");
$recent_orders = mysqli_query($conn, "SELECT o.*, c.full_name as customer_name FROM orders o JOIN customers c ON o.customer_id=c.id ORDER BY o.created_at DESC LIMIT 5");
?>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#fce4ec;color:#e91e63;"><i class="bi bi-currency-exchange"></i></div><div class="stat-number"><?php echo formatPrice($total_sales); ?></div><div class="stat-label">Total Sales</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#e3f2fd;color:#1976d2;"><i class="bi bi-receipt"></i></div><div class="stat-number"><?php echo $total_orders; ?></div><div class="stat-label">Total Orders</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#e8f5e9;color:#388e3c;"><i class="bi bi-box"></i></div><div class="stat-number"><?php echo $total_products; ?></div><div class="stat-label">Products</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#fff3e0;color:#f57c00;"><i class="bi bi-people"></i></div><div class="stat-number"><?php echo $total_customers; ?></div><div class="stat-label">Customers</div></div></div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#f3e5f5;color:#7b1fa2;"><i class="bi bi-boxes"></i></div><div class="stat-number"><?php echo $total_stock; ?></div><div class="stat-label">Stock Items</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#ffebee;color:#c62828;"><i class="bi bi-clock-history"></i></div><div class="stat-number"><?php echo $pending_orders; ?></div><div class="stat-label">Pending Orders</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#fff8e1;color:#f9a825;"><i class="bi bi-exclamation-triangle"></i></div><div class="stat-number"><?php echo mysqli_num_rows($low_stock); ?></div><div class="stat-label">Low Stock Items</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#e0f2f1;color:#00796b;"><i class="bi bi-truck"></i></div><div class="stat-number"><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status='delivered'"))['count']; ?></div><div class="stat-label">Delivered</div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Recent Orders</h5><a href="orders.php" class="btn btn-sm btn-primary">View All</a></div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php while ($o = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td>#<?php echo $o['id']; ?></td>
                            <td><?php echo $o['customer_name']; ?></td>
                            <td><?php echo formatPrice($o['grand_total']); ?></td>
                            <td><span class="badge bg-info"><?php echo strtoupper($o['payment_method']); ?></span></td>
                            <td><?php echo getStatusBadge($o['status']); ?></td>
                            <td><?php echo date('d M', strtotime($o['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Low Stock Alerts</h5></div>
            <?php if (mysqli_num_rows($low_stock) == 0): ?>
                <p class="text-muted text-center py-3">All items are well-stocked</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Product</th><th>Stock</th></tr></thead>
                    <tbody>
                        <?php while ($l = mysqli_fetch_assoc($low_stock)): ?>
                        <tr>
                            <td><?php echo $l['name']; ?></td>
                            <td><span class="badge bg-warning"><?php echo $l['stock']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>
