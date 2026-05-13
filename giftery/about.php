<?php
$page_title = 'About Us';
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = 'Please login to access the about page';
    redirect('login.php');
}

require_once 'includes/header.php';
?>
<div class="container py-5">
    <h2 class="section-title">About <?php echo SITE_NAME; ?></h2>
    <div class="row g-4 align-items-center mb-5">
        <div class="col-md-6">
            <img src="https://via.placeholder.com/600x400?text=About+Us" class="img-fluid rounded" alt="About Us">
        </div>
        <div class="col-md-6">
            <h4>Your Trusted Gift Shop</h4>
            <p>Welcome to <?php echo SITE_NAME; ?>, your number one source for unique and thoughtful gifts. We're dedicated to providing you the best gift items, with a focus on quality, customer service, and uniqueness.</p>
            <p>Founded in 2024, <?php echo SITE_NAME; ?> has come a long way from its beginnings. When we first started out, our passion for helping people find the perfect gift drove us to start this amazing journey.</p>
            <p>We now serve customers all over India and are thrilled to be a part of the gift industry.</p>
        </div>
    </div>
    <div class="row g-4 text-center mt-4">
        <div class="col-md-4">
            <div class="feature-box">
                <i class="bi bi-emoji-smile"></i>
                <h5>Our Mission</h5>
                <p class="text-muted">To make gift-giving a joyful and memorable experience for everyone.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <i class="bi bi-eye"></i>
                <h5>Our Vision</h5>
                <p class="text-muted">To be the most loved online gift shop in India.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <i class="bi bi-heart"></i>
                <h5>Our Values</h5>
                <p class="text-muted">Quality, care, creativity, and customer satisfaction above all.</p>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
