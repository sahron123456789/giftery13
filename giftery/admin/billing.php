<?php
$page_title = 'Billing';
require_once 'header.php';

$bills = mysqli_query($conn, "SELECT b.*, o.grand_total, o.status, c.full_name as customer_name FROM billing b JOIN orders o ON b.order_id=o.id JOIN customers c ON o.customer_id=c.id ORDER BY b.generated_at DESC");
?>
<div class="table-container">
    <div class="table-header"><h5 class="mb-0">Bills / Invoices</h5></div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Bill #</th><th>Order #</th><th>Customer</th><th>Subtotal</th><th>Tax</th><th>Discount</th><th>Total</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($b = mysqli_fetch_assoc($bills)): ?>
                <tr>
                    <td><strong><?php echo $b['bill_number']; ?></strong></td>
                    <td>#<?php echo $b['order_id']; ?></td>
                    <td><?php echo $b['customer_name']; ?></td>
                    <td><?php echo formatPrice($b['subtotal']); ?></td>
                    <td><?php echo formatPrice($b['tax_amount']); ?> (<?php echo $b['tax_percentage']; ?>%)</td>
                    <td><?php echo $b['discount'] > 0 ? formatPrice($b['discount']) : '-'; ?></td>
                    <td><strong><?php echo formatPrice($b['total']); ?></strong></td>
                    <td><small><?php echo date('d M Y', strtotime($b['generated_at'])); ?></small></td>
                    <td>
                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#billModal<?php echo $b['id']; ?>"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-success btn-print" onclick="printBill(<?php echo $b['id']; ?>)"><i class="bi bi-printer"></i></button>
                        <a href="../generate_pdf.php?type=bill&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger" target="_blank"><i class="bi bi-file-pdf"></i></a>
                    </td>
                </tr>
                <!-- Bill Modal -->
                <div class="modal fade" id="billModal<?php echo $b['id']; ?>" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content">
                        <div class="modal-header">
                            <h5>Invoice - <?php echo $b['bill_number']; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="billContent<?php echo $b['id']; ?>">
                            <div class="text-center mb-3">
                                <h4><?php echo SITE_NAME; ?></h4>
                                <p class="mb-0">123 Gift Street, Mumbai</p>
                                <p>Phone: +91 98765 43210</p>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <div><strong>Bill #:</strong> <?php echo $b['bill_number']; ?></div>
                                <div><strong>Date:</strong> <?php echo date('d M Y h:i A', strtotime($b['generated_at'])); ?></div>
                            </div>
                            <div><strong>Order #:</strong> <?php echo $b['order_id']; ?></div>
                            <div><strong>Customer:</strong> <?php echo $b['customer_name']; ?></div>
                            <hr>
                            <?php
                            $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$b['order_id']}");
                            ?>
                            <table class="table table-sm">
                                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                                <tbody>
                                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                    <tr><td><?php echo $item['product_name']; ?></td><td><?php echo $item['quantity']; ?></td><td><?php echo formatPrice($item['price']); ?></td><td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td></tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <hr>
                            <div class="d-flex justify-content-between"><span>Subtotal:</span><strong><?php echo formatPrice($b['subtotal']); ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Tax (<?php echo $b['tax_percentage']; ?>%):</span><strong><?php echo formatPrice($b['tax_amount']); ?></strong></div>
                            <?php if ($b['discount'] > 0): ?>
                            <div class="d-flex justify-content-between"><span>Discount:</span><strong class="text-danger">-<?php echo formatPrice($b['discount']); ?></strong></div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between"><span class="h5">Total:</span><strong class="h5 text-primary"><?php echo formatPrice($b['total']); ?></strong></div>
                            <hr>
                            <p class="text-center text-muted">Thank you for shopping with <?php echo SITE_NAME; ?>!</p>
                        </div>
                    </div></div>
                </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function printBill(id) {
    var content = document.getElementById('billContent' + id).innerHTML;
    var win = window.open('', '', 'width=800,height=600');
    win.document.write('<html><head><title>Print Invoice</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('<style>body{padding:40px;font-family:Arial,sans-serif;}@media print{body{padding:20px;}}</style>');
    win.document.write('</head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    setTimeout(function() { win.print(); win.close(); }, 500);
}
</script>
<?php require_once 'footer.php'; ?>
