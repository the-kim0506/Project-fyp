<?php
session_start();
include 'config.php';
include 'header.php';

// Buang item dari troli
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Kemaskini kuantiti item
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $quantity) {
        if ($quantity > 0) {
            $_SESSION['cart'][$id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$id]); // kalau kuantiti 0, buang item
        }
    }
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Troli Anda | Sri Seroja Aromatics</title>
<style>
body {
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background-image: url("assets/images/background1.jpeg");
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    background-attachment: fixed;
    color: #333;
    margin: 0;
}
h2 {
    text-align: center;
    margin-top: 100px;
    color: #4B0082;
}
table {
    margin: auto;
    border-collapse: collapse;
    width: 80%;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    overflow: hidden;
}
th, td {
    padding: 12px;
    text-align: center;
}
th {
    background-color: #8e24aa;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2e3fa;
}
tr:hover {
    background-color: #f3d9ff;
}
button, .btn {
    background-color: #7b1fa2;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    font-weight: 500;
    margin: 5px; 
}
button:hover, .btn:hover {
    background-color: #6a1b9a;
}
a.remove {
    color: red;
    text-decoration: none;
}
a.remove:hover {
    text-decoration: underline;
}
.total-box {
    text-align: right;
    margin-right: 10%;
    font-size: 18px;
    font-weight: bold;
    margin-top: 10px;
}
.action-buttons {
    text-align: center;
    margin-top: 20px;
}
img.product-img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    object-fit: cover;
}
.stock-info {
    color: gray;
    font-size: 13px;
}
.stock-low {
    color: red;
    font-weight: bold;
}

    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 999;
        padding: 15px 30px;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
	
</style>
</head>
<body>

<h2>🛒 Troli Anda</h2>

<?php if (!empty($_SESSION['cart'])): ?>

<form method="POST" action="">
    <table border="1">
        <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga (RM)</th>
            <th>Kuantiti</th>
            <th>Jumlah (RM)</th>
            <th>Tindakan</th>
        </tr>
        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $item):
            $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id='$id'"));
            if (!$product) continue; 
            $subtotal = $item['quantity'] * $product['price'];
            $total += $subtotal;

            // Warna amaran jika stok rendah
            $stock_class = ($product['stock'] <= 3) ? 'stock-low' : 'stock-info';
        ?>
        <tr>
            <td><img src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" class="product-img"></td>
            <td>
                <?php echo htmlspecialchars($product['product_name']); ?><br>
                <span class="<?php echo $stock_class; ?>">
                    Stok tinggal: <?php echo $product['stock']; ?> unit
                </span>
            </td>
            <td><?php echo number_format($product['price'], 2); ?></td>
            <td>
                <input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $item['quantity']; ?>" min="1" style="width:60px; text-align:center;">
            </td>
            <td><?php echo number_format($subtotal, 2); ?></td>
            <td><a href="cart.php?remove=<?php echo $id; ?>" class="remove" onclick="return confirm('Buang item ini?')">🗑 Buang</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
	
    <div class="total-box">Jumlah Keseluruhan: RM<?php echo number_format($total, 2); ?></div>

    <div class="action-buttons">
        <button type="submit" name="update_qty">💾 Kemaskini Troli</button>
        <a href="checkout.php" class="btn">💳 Checkout</a>
        <a href="clear_cart.php" class="btn" style="background:red;">🗑 Kosongkan Troli</a>
    </div>
</form>
<?php else: ?>
    <p style="text-align:center;">Troli anda kosong 😅</p>
<?php endif; ?>

</body>
</html>

<?php include 'footer.php'; ?>
