<?php
$page_title = 'Products';
require_once 'header.php';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $sale_price = $_POST['sale_price'] ? (float)$_POST['sale_price'] : 'NULL';
    $category_id = (int)$_POST['category_id'];
    $stock = (int)$_POST['stock'];
    $low_stock_threshold = (int)$_POST['low_stock_threshold'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = $_POST['status'];

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image']);
        if ($upload) $image = basename($upload);
    }

    if ($_POST['action'] == 'add') {
        $img_col = $image ? "'$image'" : "NULL";
        mysqli_query($conn, "INSERT INTO products (name, description, price, sale_price, category_id, stock, low_stock_threshold, featured, status, image)
            VALUES ('$name', '$description', $price, $sale_price, $category_id, $stock, $low_stock_threshold, $featured, '$status', $img_col)");
        $_SESSION['success'] = 'Product added successfully';
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        $img_col = $image ? ", image='$image'" : "";
        mysqli_query($conn, "UPDATE products SET name='$name', description='$description', price=$price, sale_price=$sale_price, category_id=$category_id, stock=$stock, low_stock_threshold=$low_stock_threshold, featured=$featured, status='$status' $img_col WHERE id=$id");
        $_SESSION['success'] = 'Product updated successfully';
    }
    redirect('products.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    $_SESSION['success'] = 'Product deleted';
    redirect('products.php');
}

$products = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC");
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0">All Products</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-plus"></i> Add Product</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Sale</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td><img src="<?php echo (!empty($p['image']) && file_exists('../uploads/' . $p['image'])) ? '../uploads/' . $p['image'] : 'https://via.placeholder.com/50/e91e63/ffffff?text=P'; ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px;"></td>
                    <td><?php echo $p['name']; ?></td>
                    <td><?php echo $p['category_name']; ?></td>
                    <td><?php echo formatPrice($p['price']); ?></td>
                    <td><?php echo $p['sale_price'] ? formatPrice($p['sale_price']) : '-'; ?></td>
                    <td><span class="badge bg-<?php echo $p['stock'] > $p['low_stock_threshold'] ? 'success' : 'warning'; ?>"><?php echo $p['stock']; ?></span></td>
                    <td><?php echo getStatusBadge($p['status']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary edit-product" data-id="<?php echo $p['id']; ?>" data-name="<?php echo $p['name']; ?>" data-description="<?php echo htmlspecialchars($p['description']); ?>" data-price="<?php echo $p['price']; ?>" data-sale="<?php echo $p['sale_price']; ?>" data-category="<?php echo $p['category_id']; ?>" data-stock="<?php echo $p['stock']; ?>" data-low="<?php echo $p['low_stock_threshold']; ?>" data-featured="<?php echo $p['featured']; ?>" data-status="<?php echo $p['status']; ?>"><i class="bi bi-pencil"></i></button>
                        <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" id="modalTitle">Add Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="productId" value="">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" id="pName" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Category *</label>
                            <select name="category_id" id="pCategory" class="form-select" required>
                                <?php mysqli_data_seek($categories, 0); while ($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" id="pDescription" class="form-control" rows="3"></textarea></div>
                        <div class="col-md-3"><label class="form-label">Price *</label><input type="number" step="0.01" name="price" id="pPrice" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Sale Price</label><input type="number" step="0.01" name="sale_price" id="pSale" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Stock *</label><input type="number" name="stock" id="pStock" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Low Stock Alert</label><input type="number" name="low_stock_threshold" id="pLow" class="form-control" value="5"></div>
                        <div class="col-md-6">
                            <label class="form-label">Image</label><input type="file" name="image" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="pStatus" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-check"><input type="checkbox" name="featured" id="pFeatured" class="form-check-input" value="1"><label class="form-check-label">Featured</label></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-product').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('modalTitle').textContent = 'Edit Product';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('productId').value = this.dataset.id;
        document.getElementById('pName').value = this.dataset.name;
        document.getElementById('pDescription').value = this.dataset.description;
        document.getElementById('pPrice').value = this.dataset.price;
        document.getElementById('pSale').value = this.dataset.sale || '';
        document.getElementById('pCategory').value = this.dataset.category;
        document.getElementById('pStock').value = this.dataset.stock;
        document.getElementById('pLow').value = this.dataset.low;
        document.getElementById('pStatus').value = this.dataset.status;
        document.getElementById('pFeatured').checked = this.dataset.featured == '1';
        new bootstrap.Modal(document.getElementById('productModal')).show();
    });
});
document.getElementById('productModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('modalTitle').textContent = 'Add Product';
    document.getElementById('formAction').value = 'add';
    document.getElementById('productId').value = '';
    document.getElementById('pName').value = '';
    document.getElementById('pDescription').value = '';
    document.getElementById('pPrice').value = '';
    document.getElementById('pSale').value = '';
    document.getElementById('pStock').value = '';
    document.getElementById('pLow').value = '5';
    document.getElementById('pFeatured').checked = false;
});
</script>
<?php require_once 'footer.php'; ?>
