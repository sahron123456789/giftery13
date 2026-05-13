<?php
$page_title = 'Categories';
require_once 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    if (isset($_POST['id'])) {
        mysqli_query($conn, "UPDATE categories SET name='$name', description='$desc' WHERE id={$_POST['id']}");
        $_SESSION['success'] = 'Category updated';
    } else {
        mysqli_query($conn, "INSERT INTO categories (name, description) VALUES ('$name', '$desc')");
        $_SESSION['success'] = 'Category added';
    }
    redirect('categories.php');
}

if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM categories WHERE id={$_GET['delete']}");
    $_SESSION['success'] = 'Category deleted';
    redirect('categories.php');
}

$categories = mysqli_query($conn, "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) as product_count FROM categories c ORDER BY c.name");
?>
<div class="table-container">
    <div class="table-header">
        <h5 class="mb-0">Categories</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#catModal"><i class="bi bi-plus"></i> Add Category</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <tr>
                    <td><strong><?php echo $cat['name']; ?></strong></td>
                    <td><?php echo $cat['description']; ?></td>
                    <td><span class="badge bg-primary"><?php echo $cat['product_count']; ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary edit-cat" data-id="<?php echo $cat['id']; ?>" data-name="<?php echo $cat['name']; ?>" data-desc="<?php echo $cat['description']; ?>"><i class="bi bi-pencil"></i></button>
                        <a href="?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="catModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" id="catModalTitle">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="catId" value="">
                    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" id="catName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" id="catDesc" class="form-control"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.edit-cat').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('catModalTitle').textContent = 'Edit Category';
        document.getElementById('catId').value = this.dataset.id;
        document.getElementById('catName').value = this.dataset.name;
        document.getElementById('catDesc').value = this.dataset.desc;
        new bootstrap.Modal(document.getElementById('catModal')).show();
    });
});
document.getElementById('catModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('catModalTitle').textContent = 'Add Category';
    document.getElementById('catId').value = '';
    document.getElementById('catName').value = '';
    document.getElementById('catDesc').value = '';
});
</script>
<?php require_once 'footer.php'; ?>
