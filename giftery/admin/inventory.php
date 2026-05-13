<?php
$page_title = 'Inventory';
require_once 'header.php';

// Update stock
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_stock'])) {
    $product_id = (int)$_POST['product_id'];
    $new_stock = (int)$_POST['new_stock'];
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stock FROM products WHERE id=$product_id"));
    $change = $new_stock - $old['stock'];

    mysqli_query($conn, "UPDATE products SET stock=$new_stock WHERE id=$product_id");
    if ($change != 0) {
        $reason = mysqli_real_escape_string($conn, $_POST['reason'] ?? 'Manual adjustment');
        mysqli_query($conn, "INSERT INTO inventory_log (product_id, quantity_change, reason) VALUES ($product_id, $change, '$reason')");
    }
    $_SESSION['success'] = 'Stock updated';
    redirect('inventory.php');
}

$products = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.stock ASC");
$logs = mysqli_query($conn, "SELECT l.*, p.name as product_name FROM inventory_log l JOIN products p ON l.product_id=p.id ORDER BY l.created_at DESC LIMIT 20");
?>
<div class="row g-4">
    <div class="col-md-8">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Stock Levels</h5></div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Product</th><th>Category</th><th>Current Stock</th><th>Low Alert</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <tr class="<?php echo $p['stock'] <= $p['low_stock_threshold'] ? 'table-warning' : ''; ?>">
                            <td><?php echo $p['name']; ?></td>
                            <td><?php echo $p['category_name']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $p['stock'] > $p['low_stock_threshold'] ? 'success' : ($p['stock'] > 0 ? 'warning' : 'danger'); ?> fs-6">
                                    <?php echo $p['stock']; ?>
                                </span>
                            </td>
                            <td><?php echo $p['low_stock_threshold']; ?></td>
                            <td><?php echo $p['stock'] > $p['low_stock_threshold'] ? '<span class="text-success">In Stock</span>' : ($p['stock'] > 0 ? '<span class="text-warning">Low Stock</span>' : '<span class="text-danger">Out of Stock</span>'); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary update-stock" data-id="<?php echo $p['id']; ?>" data-name="<?php echo $p['name']; ?>" data-stock="<?php echo $p['stock']; ?>"><i class="bi bi-pencil-square"></i> Update</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-container">
            <div class="table-header"><h5 class="mb-0">Recent Activity</h5></div>
            <div style="max-height:500px;overflow-y:auto;">
                <table class="table table-sm">
                    <thead><tr><th>Product</th><th>Change</th><th>Reason</th><th>Time</th></tr></thead>
                    <tbody>
                        <?php while ($l = mysqli_fetch_assoc($logs)): ?>
                        <tr>
                            <td><small><?php echo $l['product_name']; ?></small></td>
                            <td><span class="badge bg-<?php echo $l['quantity_change'] > 0 ? 'success' : 'danger'; ?>"><?php echo $l['quantity_change'] > 0 ? '+' : ''; ?><?php echo $l['quantity_change']; ?></span></td>
                            <td><small><?php echo $l['reason']; ?></small></td>
                            <td><small><?php echo date('H:i', strtotime($l['created_at'])); ?></small></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Update Stock Modal -->
<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5>Update Stock</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="update_stock" value="1">
                    <input type="hidden" name="product_id" id="stockProductId" value="">
                    <p><strong id="stockProductName"></strong></p>
                    <div class="mb-3"><label class="form-label">Current Stock: <span id="currentStock" class="badge bg-info"></span></label></div>
                    <div class="mb-3"><label class="form-label">New Stock *</label><input type="number" name="new_stock" id="newStock" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Reason</label><input type="text" name="reason" class="form-control" placeholder="e.g., Stock received, Adjustment"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.update-stock').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('stockProductId').value = this.dataset.id;
        document.getElementById('stockProductName').textContent = this.dataset.name;
        document.getElementById('currentStock').textContent = this.dataset.stock;
        document.getElementById('newStock').value = this.dataset.stock;
        new bootstrap.Modal(document.getElementById('stockModal')).show();
    });
});
</script>
<?php require_once 'footer.php'; ?>
