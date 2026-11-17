<?php
session_start();
include 'config.php';

// Semak jika bukan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Bila admin tekan “kemaskini stok”
if (isset($_POST['update_stock'])) {
    foreach ($_POST['stock'] as $id => $new_stock) {
        $new_stock = (int)$new_stock;
        $id = (int)$id;
        mysqli_query($conn, "UPDATE products SET stock='$new_stock' WHERE product_id='$id'");
    }
    $message = "✅ Stok berjaya dikemaskini!";
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Urus Stok Produk | Admin</title>
<style>
body {
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background: #f9f5ff;
    margin: 0;
    padding: 0;
}
h2 {
    text-align: center;
    color: #4B0082;
    margin-top: 30px;
}
.container {
    width: 90%;
    margin: 20px auto;
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}
th {
    background-color: #8e24aa;
    color: white;
}
input[type='number'] {
    width: 80px;
    text-align: center;
}
button {
    background-color: #6a1b9a;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background-color: #4a0072;
}
.message {
    text-align: center;
    color: green;
    font-weight: bold;
}
img {
    width: 70px;
    height: 70px;
    border-radius: 8px;
    object-fit: cover;
}
</style>
</head>
<body>

<h2>📦 Urus Stok Produk</h2>

<div class="container">
<?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

<form method="POST">
<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga (RM)</th>
        <th>Stok Sekarang</th>
        <th>Kemaskini Stok</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($products)) : ?>
    <tr>
        <td><img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt=""></td>
        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td><?php echo number_format($row['price'], 2); ?></td>
        <td><?php echo $row['stock']; ?></td>
        <td>
            <input type="number" name="stock[<?php echo $row['product_id']; ?>]" value="<?php echo $row['stock']; ?>" min="0">
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<div style="text-align:center; margin-top:20px;">
    <button type="submit" name="update_stock">💾 Simpan Perubahan</button>
</div>
</form>
</div>

</body>
</html>
