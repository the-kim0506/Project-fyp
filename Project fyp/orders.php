<?php
session_start();
include 'header.php';

// ✅ Connect to MySQL
$conn = mysqli_connect("localhost", "root", "", "sri_seroja");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// For now, assume user_id = 1
$user_id = 1;

// ✅ Fetch all orders
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="ms">
<body>
<h2 style="text-align:center;">📦 Senarai Pesanan Anda</h2>

<?php if (mysqli_num_rows($orders) > 0): ?>
    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
        <div style="border:1px solid #ccc;border-radius:10px;margin:20px;padding:15px;">
            <h3>Pesanan #<?= $order['order_id'] ?> (<?= htmlspecialchars($order['order_status']) ?>)</h3>
            <p><strong>Tarikh:</strong> <?= $order['order_date'] ?></p>

            <table border="1" cellspacing="0" cellpadding="8" width="100%">
                <tr>
                    <th>Produk</th>
                    <th>Kuantiti</th>
                    <th>Harga (RM)</th>
                    <th>Jumlah (RM)</th>
                </tr>
                <?php
                $items = mysqli_query($conn, "
                    SELECT oi.*, p.product_name 
                    FROM order_item oi 
                    JOIN products p ON oi.product_id = p.product_id
                    WHERE order_id = {$order['order_id']}
                ");
                $total = 0;
                while ($item = mysqli_fetch_assoc($items)):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3" align="right"><strong>Jumlah Keseluruhan:</strong></td>
                    <td><strong>RM<?= number_format($total, 2) ?></strong></td>
                </tr>
            </table>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center;">Tiada pesanan ditemui.</p>
<?php endif; ?>

</body>
</html>

<?php
mysqli_close($conn);
include 'footer.php';
?>
