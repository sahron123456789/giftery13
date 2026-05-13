<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['customer_id']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/fpdf.php';

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!$id || !in_array($type, ['order', 'bill'])) {
    die('Invalid request');
}

if ($type == 'order') {
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT o.*, c.full_name, c.email, c.phone FROM orders o JOIN customers c ON o.customer_id=c.id WHERE o.id=$id"));
    if (!$order) die('Order not found');
    $cid = $_SESSION['customer_id'] ?? 0;
    if ($order['customer_id'] != $cid && !isset($_SESSION['user_id'])) {
        die('Unauthorized');
    }
    $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$id");
    $bill = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM billing WHERE order_id=$id"));
    $title = "Order #$id";
    $bill_no = $bill ? $bill['bill_number'] : 'N/A';
} else {
    $bill = mysqli_fetch_assoc(mysqli_query($conn, "SELECT b.*, o.grand_total, o.status, o.delivery_address, o.delivery_city, o.payment_method, c.full_name as customer_name, c.email, c.phone FROM billing b JOIN orders o ON b.order_id=o.id JOIN customers c ON o.customer_id=c.id WHERE b.id=$id"));
    if (!$bill) die('Bill not found');
    $id = $bill['order_id'];
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id={$bill['order_id']}"));
    $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id={$bill['order_id']}");
    $title = "Invoice {$bill['bill_number']}";
    $bill_no = $bill['bill_number'];
}

$pdf = new FPDF();
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 10, SITE_NAME, 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, '123 Gift Street, Mumbai - 400053', 0, 1, 'C');
$pdf->Cell(0, 6, 'Phone: +91 98765 43210 | Email: info@giftery.com', 0, 1, 'C');
$pdf->Ln(5);

// Invoice Title
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, $type == 'bill' ? 'TAX INVOICE' : 'ORDER SUMMARY', 0, 1, 'C');
$pdf->Ln(3);

// Line
$pdf->SetDrawColor(200, 0, 0);
$pdf->SetLineWidth(0.5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->Ln(5);

// Bill info
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(50, 6, 'Bill No: ' . $bill_no, 0, 0);
$pdf->Cell(0, 6, 'Date: ' . date('d M Y h:i A', strtotime($order['created_at'])), 0, 1, 'R');
$pdf->Cell(50, 6, 'Order No: #' . $id, 0, 1);
$pdf->Ln(3);

// Customer info
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, 'Customer Details:', 0, 1);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Name: ' . ($type == 'order' ? $order['full_name'] : $bill['customer_name']), 0, 1);
$pdf->Cell(0, 6, 'Email: ' . ($type == 'order' ? $order['email'] : $bill['email']), 0, 1);
$pdf->Cell(0, 6, 'Phone: ' . ($type == 'order' ? $order['phone'] : $bill['phone']), 0, 1);
$pdf->Cell(0, 6, 'Delivery: ' . $order['delivery_address'] . ', ' . $order['delivery_city'], 0, 1);
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(80, 8, 'Item', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Qty', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Price', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Total', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$total = 0;
while ($item = mysqli_fetch_assoc($items)):
    $line_total = $item['price'] * $item['quantity'];
    $total += $line_total;
    $pdf->Cell(80, 7, $item['product_name'], 1);
    $pdf->Cell(20, 7, $item['quantity'], 1, 0, 'C');
    $pdf->Cell(40, 7, 'Rs ' . number_format($item['price'], 2), 1, 0, 'R');
    $pdf->Cell(40, 7, 'Rs ' . number_format($line_total, 2), 1, 1, 'R');
endwhile;

// Totals
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(140, 7, 'Subtotal', 1, 0, 'R');
$pdf->Cell(40, 7, 'Rs ' . number_format($total, 2), 1, 1, 'R');

if ($order['tax'] > 0) {
    $pdf->Cell(140, 7, 'Tax (5%)', 1, 0, 'R');
    $pdf->Cell(40, 7, 'Rs ' . number_format($order['tax'], 2), 1, 1, 'R');
}

if ($order['discount'] > 0) {
    $pdf->Cell(140, 7, 'Discount', 1, 0, 'R');
    $pdf->Cell(40, 7, '-Rs ' . number_format($order['discount'], 2), 1, 1, 'R');
}

$pdf->SetFillColor(220, 20, 60);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(140, 8, 'GRAND TOTAL', 1, 0, 'R', true);
$pdf->Cell(40, 8, 'Rs ' . number_format($order['grand_total'], 2), 1, 1, 'R', true);

$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(5);

// Payment info
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Payment Method: ' . strtoupper($order['payment_method']), 0, 1);
$pdf->Cell(0, 6, 'Payment Status: ' . ucfirst($order['payment_status']), 0, 1);
$pdf->Cell(0, 6, 'Order Status: ' . ucfirst($order['status']), 0, 1);

// Footer
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 5, 'Thank you for shopping with ' . SITE_NAME . '!', 0, 1, 'C');
$pdf->Cell(0, 5, 'This is a computer-generated invoice.', 0, 1, 'C');

$filename = $type == 'bill' ? 'Invoice_' . $bill_no : 'Order_' . $id;
$pdf->Output('D', $filename . '.pdf');
