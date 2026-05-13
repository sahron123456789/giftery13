<?php
$page_title = 'Customers';
require_once 'header.php';
$customers = mysqli_query($conn, "SELECT c.*, (SELECT COUNT(*) FROM orders WHERE customer_id=c.id) as order_count, (SELECT COALESCE(SUM(grand_total),0) FROM orders WHERE customer_id=c.id) as total_spent FROM customers c ORDER BY c.created_at DESC");
?>
<div class="table-container">
    <div class="table-header"><h5 class="mb-0">All Customers</h5><span><?php echo mysqli_num_rows($customers); ?> total</span></div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Orders</th><th>Total Spent</th><th>Registered</th></tr></thead>
            <tbody>
                <?php while ($c = mysqli_fetch_assoc($customers)): ?>
                <tr>
                    <td><strong><?php echo $c['full_name']; ?></strong></td>
                    <td><?php echo $c['email']; ?></td>
                    <td><?php echo $c['phone'] ?? '-'; ?></td>
                    <td><?php echo $c['city'] ?? '-'; ?></td>
                    <td><span class="badge bg-primary"><?php echo $c['order_count']; ?></span></td>
                    <td><?php echo formatPrice($c['total_spent']); ?></td>
                    <td><small><?php echo date('d M Y', strtotime($c['created_at'])); ?></small></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'footer.php'; ?>
