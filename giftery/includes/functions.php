<?php
function isLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function isAdmin() {
    return isset($_SESSION['user_id']);
}

function getCartCount($customer_id) {
    global $conn;
    $q = mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as count FROM cart WHERE customer_id=$customer_id");
    $r = mysqli_fetch_assoc($q);
    return $r['count'] ?? 0;
}

function getTotalCartAmount($customer_id) {
    global $conn;
    $q = mysqli_query($conn, "SELECT COALESCE(SUM(c.quantity * COALESCE(p.sale_price, p.price)),0) as total FROM cart c JOIN products p ON c.product_id=p.id WHERE c.customer_id=$customer_id");
    $r = mysqli_fetch_assoc($q);
    return $r['total'] ?? 0;
}

function formatPrice($price) {
    return 'Rs ' . number_format($price, 2);
}

function getStatusBadge($status) {
    $colors = [
        'pending' => 'warning',
        'accepted' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        'paid' => 'success',
        'pending_payment' => 'warning',
        'active' => 'success',
        'inactive' => 'secondary'
    ];
    $color = $colors[$status] ?? 'secondary';
    return "<span class='badge bg-$color'>$status</span>";
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function uploadImage($file, $target_dir = null) {
    if ($target_dir === null) $target_dir = dirname(__DIR__) . '/uploads/';
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) return false;
    if ($file['size'] > 5000000) return false;
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $target = $target_dir . $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $filename;
    }
    return false;
}

function productImage($image_name) {
    if (!empty($image_name) && file_exists(dirname(__DIR__) . '/uploads/' . $image_name)) {
        return SITE_URL . '/uploads/' . $image_name;
    }
    return 'https://via.placeholder.com/400x300/e91e63/ffffff?text=Gift';
}

function productImageSmall($image_name) {
    if (!empty($image_name) && file_exists(dirname(__DIR__) . '/uploads/' . $image_name)) {
        return SITE_URL . '/uploads/' . $image_name;
    }
    return 'https://via.placeholder.com/80x80/e91e63/ffffff?text=Gift';
}
?>
