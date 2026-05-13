<?php
$page_title = 'Shop';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to access the shop';
    redirect('login.php');
}

require_once 'includes/header.php';

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where = "WHERE p.status='active'";
if ($category_filter > 0) $where .= " AND p.category_id=$category_filter";
if ($search) $where .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";

$products = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id $where ORDER BY p.created_at DESC");
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card p-3 mb-4">
                <h5><i class="bi bi-funnel"></i> Filters</h5>
                <hr>
                <h6>Categories</h6>
                <div class="list-group list-group-flush">
                    <a href="shop.php" class="list-group-item list-group-item-action <?php echo !$category_filter ? 'active' : ''; ?>">All Categories</a>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                    <a href="shop.php?category=<?php echo $cat['id']; ?>" class="list-group-item list-group-item-action <?php echo $category_filter == $cat['id'] ? 'active' : ''; ?>">
                        <?php echo $cat['name']; ?>
                    </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    <?php if ($search): ?>
                        Search: "<?php echo $search; ?>"
                    <?php else: ?>
                        All Products
                    <?php endif; ?>
                </h4>
                <form class="d-flex" method="GET" action="shop.php">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search gifts..." value="<?php echo $search; ?>">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="row g-4">
                <?php if (mysqli_num_rows($products) == 0): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-box-seam"></i>
                        <h4>No products found</h4>
                        <p class="text-muted">Try a different search or category</p>
                    </div>
                </div>
                <?php endif; ?>
                <?php while ($item = mysqli_fetch_assoc($products)): ?>
                <div class="col-6 col-lg-4">
                    <div class="card product-card h-100 position-relative">
                        <?php if ($item['stock'] <= $item['low_stock_threshold'] && $item['stock'] > 0): ?>
                            <span class="badge bg-warning stock-badge">Only <?php echo $item['stock']; ?> left</span>
                        <?php elseif ($item['stock'] == 0): ?>
                            <span class="badge bg-danger stock-badge">Out of Stock</span>
                        <?php endif; ?>
                        <img src="<?php echo productImage($item['image']); ?>" class="card-img-top" alt="<?php echo $item['name']; ?>">
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted small mb-1"><?php echo $item['category_name']; ?></p>
                            <h6 class="card-title"><?php echo $item['name']; ?></h6>
                            <div class="mt-auto">
                                <div class="mb-2">
                                    <span class="price"><?php echo formatPrice($item['sale_price'] ?? $item['price']); ?></span>
                                    <?php if ($item['sale_price']): ?>
                                        <span class="old-price ms-2"><?php echo formatPrice($item['price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($item['stock'] > 0): ?>
                                    <?php if (isset($_SESSION['customer_id'])): ?>
                                    <form class="add-to-cart-form">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Add to Cart</button>
                                    </form>
                                    <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary btn-sm w-100">Login to Buy</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
