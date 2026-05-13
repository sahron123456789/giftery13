<?php
$page_title = 'Reports';
require_once 'header.php';

// Daily Sales
$daily_sales = mysqli_query($conn, "SELECT DATE(created_at) as date, COUNT(*) as orders, COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled' GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 7");

// Monthly Sales
$monthly_sales = mysqli_query($conn, "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as orders, COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled' GROUP BY month ORDER BY month DESC LIMIT 12");

// Best selling products
$best_sellers = mysqli_query($conn, "SELECT oi.product_name, SUM(oi.quantity) as total_qty, SUM(oi.quantity * oi.price) as total_revenue FROM order_items oi JOIN orders o ON oi.order_id=o.id WHERE o.status!='cancelled' GROUP BY oi.product_id, oi.product_name ORDER BY total_qty DESC LIMIT 10");

// Stock report
$stock_report = mysqli_query($conn, "SELECT p.name, p.stock, p.low_stock_threshold, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.stock ASC");

// Total summary
$today_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled' AND DATE(created_at)=CURDATE()"))['total'];
$week_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled' AND YEARWEEK(created_at)=YEARWEEK(CURDATE())"))['total'];
$month_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total),0) as total FROM orders WHERE status!='cancelled' AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())"))['total'];
?>
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-label">Today's Sales</div><div class="stat-number text-primary"><?php echo formatPrice($today_sales); ?></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-label">This Week</div><div class="stat-number text-primary"><?php echo formatPrice($week_sales); ?></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-label">This Month</div><div class="stat-number text-primary"><?php echo formatPrice($month_sales); ?></div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="report-card">
            <h5><i class="bi bi-graph-up"></i> Daily Sales (Last 7 Days)</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($daily_sales)): ?>
                        <tr><td><?php echo $d['date']; ?></td><td><span class="badge bg-primary"><?php echo $d['orders']; ?></span></td><td><strong><?php echo formatPrice($d['total']); ?></strong></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="report-card">
            <h5><i class="bi bi-calendar"></i> Monthly Sales</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Month</th><th>Orders</th><th>Revenue</th></tr></thead>
                    <tbody>
                        <?php while ($m = mysqli_fetch_assoc($monthly_sales)): ?>
                        <tr><td><?php echo $m['month']; ?></td><td><span class="badge bg-primary"><?php echo $m['orders']; ?></span></td><td><strong><?php echo formatPrice($m['total']); ?></strong></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="report-card">
            <h5><i class="bi bi-star"></i> Best Selling Products</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>#</th><th>Product</th><th>Total Sold</th><th>Revenue</th></tr></thead>
                    <tbody>
                        <?php $i = 1; while ($b = mysqli_fetch_assoc($best_sellers)): ?>
                        <tr><td><?php echo $i++; ?></td><td><?php echo $b['product_name']; ?></td><td><span class="badge bg-success"><?php echo $b['total_qty']; ?></span></td><td><?php echo formatPrice($b['total_revenue']); ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="report-card">
            <h5><i class="bi bi-boxes"></i> Stock Report</h5>
            <div class="table-responsive" style="max-height:300px;overflow-y:auto;">
                <table class="table table-sm">
                    <thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while ($s = mysqli_fetch_assoc($stock_report)): ?>
                        <tr class="<?php echo $s['stock'] <= $s['low_stock_threshold'] ? 'table-warning' : ''; ?>">
                            <td><?php echo $s['name']; ?></td>
                            <td><?php echo $s['category_name']; ?></td>
                            <td><span class="badge bg-<?php echo $s['stock'] > $s['low_stock_threshold'] ? 'success' : 'warning'; ?>"><?php echo $s['stock']; ?></span></td>
                            <td><?php echo $s['stock'] > $s['low_stock_threshold'] ? 'In Stock' : ($s['stock'] > 0 ? 'Low' : 'Out'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>
