</div>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="bi bi-gift-fill"></i> <?php echo SITE_NAME; ?></h5>
                <p>Your one-stop shop for unique and thoughtful gifts for every occasion.</p>
            </div>
            <div class="col-md-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Categories</h6>
                <ul class="list-unstyled">
                    <?php
                    $cat_q2 = mysqli_query($conn, "SELECT * FROM categories LIMIT 5");
                    while ($cat2 = mysqli_fetch_assoc($cat_q2)) {
                        echo "<li><a href='" . SITE_URL . "/shop.php?category={$cat2['id']}'>{$cat2['name']}</a></li>";
                    }
                    ?>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Contact Info</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-geo-alt"></i> 123 Gift Street, Mumbai</li>
                    <li><i class="bi bi-envelope"></i> info@giftery.com</li>
                    <li><i class="bi bi-phone"></i> +91 98765 43210</li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
