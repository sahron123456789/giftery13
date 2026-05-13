<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    header("Location: admin/index.php");
    exit;
}
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'includes/header.php';

$featured = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.featured=1 AND p.status='active' LIMIT 8");
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1>Find the Perfect Gift</h1>
        <p class="lead mb-4">Unique and thoughtful gifts for every occasion</p>
        <a href="shop.php" class="btn btn-light btn-lg px-5">Shop Now</a>
    </div>
</section>

<div class="container">
    <!-- Categories -->
    <section class="my-5">
        <h2 class="section-title">Shop by Category</h2>
        <div class="row g-4">
            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
            <div class="col-6 col-md-4 col-lg">
                <a href="shop.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                    <div class="category-card">
                        <i class="bi bi-gift"></i>
                        <h5><?php echo $cat['name']; ?></h5>
                        <small class="text-muted">Explore Now</small>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="my-5">
        <h2 class="section-title">Featured Gifts</h2>
        <div class="row g-4">
            <?php while ($item = mysqli_fetch_assoc($featured)): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 position-relative">
                    <?php if ($item['sale_price'] && $item['sale_price'] < $item['price']): ?>
                        <span class="badge bg-danger stock-badge">Sale</span>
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
                            <a href="product.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Offer Banner -->
    <section class="offer-banner">
        <h2>Special Offers</h2>
        <div class="discount-text">Up to 50% OFF</div>
        <p class="mb-4">On selected gift items. Limited time offer!</p>
        <a href="shop.php" class="btn btn-light btn-lg px-5">Shop Deals</a>
    </section>

    <!-- About Section -->
    <section class="my-5 text-center">
        <h2 class="section-title">About Giftery</h2>
        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-truck"></i>
                    <h5>Fast Delivery</h5>
                    <p class="text-muted">Free delivery on orders above Rs 500</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-shield-check"></i>
                    <h5>Quality Guaranteed</h5>
                    <p class="text-muted">100% satisfaction guarantee</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-headset"></i>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Dedicated customer support</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>
