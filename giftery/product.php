<?php
$page_title = 'Product Details';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to view product details';
    redirect('login.php');
}

require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=$id");
if (mysqli_num_rows($product) == 0) { echo "<div class='container'><h3>Product not found</h3></div>"; require_once 'includes/footer.php'; exit; }
$item = mysqli_fetch_assoc($product);
$related = mysqli_query($conn, "SELECT * FROM products WHERE category_id={$item['category_id']} AND id != $id AND status='active' LIMIT 4");
?>
<div class="container py-4">
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
        <li class="breadcrumb-item"><a href="shop.php?category=<?php echo $item['category_id']; ?>"><?php echo $item['category_name']; ?></a></li>
        <li class="breadcrumb-item active"><?php echo $item['name']; ?></li>
    </ol></nav>
    <div class="row g-4">
        <div class="col-md-5">
            <img src="<?php echo productImage($item['image']); ?>" class="img-fluid rounded" alt="<?php echo $item['name']; ?>">
        </div>
        <div class="col-md-7">
            <h2><?php echo $item['name']; ?></h2>
            <p class="text-muted"><?php echo $item['category_name']; ?></p>
            <h3 class="text-primary"><?php echo formatPrice($item['sale_price'] ?? $item['price']); ?></h3>
            <?php if ($item['sale_price']): ?>
                <p><span class="old-price"><?php echo formatPrice($item['price']); ?></span> <span class="badge bg-danger">Save <?php echo formatPrice($item['price'] - $item['sale_price']); ?></span></p>
            <?php endif; ?>
            <p><?php echo nl2br($item['description']); ?></p>
            <p><strong>Stock:</strong>
                <?php if ($item['stock'] > 10): ?>
                    <span class="text-success">In Stock (<?php echo $item['stock']; ?>)</span>
                <?php elseif ($item['stock'] > 0): ?>
                    <span class="text-warning">Only <?php echo $item['stock']; ?> left</span>
                <?php else: ?>
                    <span class="text-danger">Out of Stock</span>
                <?php endif; ?>
            </p>
            <?php if ($item['stock'] > 0): ?>
                <?php if (isset($_SESSION['customer_id'])): ?>
                <form class="add-to-cart-form">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-auto"><label class="fw-bold">Qty:</label></div>
                        <div class="col-auto"><input type="number" name="quantity" value="1" min="1" max="<?php echo $item['stock']; ?>" class="form-control" style="width:70px"></div>
                    </div>
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                </form>
                <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-lg">Login to Purchase</a>
                <?php endif; ?>
                <div class="mt-3">
                    <a href="https://api.whatsapp.com/send?text=<?php echo urlencode("Check out this product at " . SITE_NAME . ":\n\n{$item['name']}\nPrice: Rs " . number_format($item['sale_price'] ?? $item['price'], 2) . "\n\n" . SITE_URL . "/product.php?id={$item['id']}"); ?>" target="_blank" class="btn btn-outline-success">
                        <i class="bi bi-whatsapp"></i> Share on WhatsApp
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (mysqli_num_rows($related) > 0): ?>
    <hr class="my-5">
    <h3 class="section-title">Related Products</h3>
    <div class="row g-4">
        <?php while ($rel = mysqli_fetch_assoc($related)): ?>
        <div class="col-6 col-md-3">
            <div class="card product-card h-100">
                <img src="<?php echo productImage($rel['image']); ?>" class="card-img-top" alt="<?php echo $rel['name']; ?>">
                <div class="card-body">
                    <h6><?php echo $rel['name']; ?></h6>
                    <span class="price"><?php echo formatPrice($rel['sale_price'] ?? $rel['price']); ?></span>
                    <a href="product.php?id=<?php echo $rel['id']; ?>" class="btn btn-outline-primary btn-sm w-100 mt-2">View</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
