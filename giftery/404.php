<?php
$page_title = '404';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>
<div class="container py-5 text-center">
    <div class="py-5">
        <i class="bi bi-emoji-frown" style="font-size:5rem;color:var(--primary);"></i>
        <h1 class="display-4">404</h1>
        <h4>Page Not Found</h4>
        <p class="text-muted">The page you're looking for doesn't exist or has been moved.</p>
        <a href="index.php" class="btn btn-primary btn-lg"><i class="bi bi-house"></i> Go Home</a>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
