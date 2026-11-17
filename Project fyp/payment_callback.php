<?php
include 'config.php';

$billcode = $_POST['billCode'] ?? '';
$paymentStatus = $_POST['status'] ?? '';

if ($billcode && $paymentStatus == 1) {
    // You may store mapping billcode → order_id in your orders table
    $order_id = $_POST['order_id'] ?? 0;
    mysqli_query($conn, "UPDATE orders SET payment_status='Paid' WHERE id='$order_id'");
}
?>
