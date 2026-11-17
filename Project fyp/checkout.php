<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;
$insufficient_stock = []; // 🟡 simpan senarai produk tak cukup stok

// 🔍 Semak semua produk dalam cart
foreach ($_SESSION['cart'] as $product_id => $item) {
    $quantity_requested = $item['quantity'];

    $result = mysqli_query($conn, "SELECT stock, product_name, price FROM products WHERE product_id = '$product_id'");
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        $insufficient_stock[] = "Produk ID $product_id tidak ditemui dalam sistem";
        continue;
    }

    // Jika stok tak cukup
    if ($quantity_requested > $product['stock']) {
        $insufficient_stock[] = "{$product['product_name']} (stok tinggal {$product['stock']})";
    } else {
        // Hanya kira jumlah kalau stok cukup
        $total += $product['price'] * $quantity_requested;
    }
}

// 🚨 Jika ada produk tak cukup stok
if (!empty($insufficient_stock)) {
    $list = implode("\\n- ", $insufficient_stock);
    echo "<script>alert('Maaf, produk berikut tidak mencukupi stok:\\n- $list'); window.location='cart.php';</script>";
    exit();
}

// ✅ Jika semua stok cukup → teruskan transaksi
mysqli_begin_transaction($conn);

try {
    $insert_order = "INSERT INTO orders (user_id, total_amount, payment_status, delivery_status)
                     VALUES ('$user_id', '$total', 'Pending', 'Processing')";
    mysqli_query($conn, $insert_order);

    $order_id = mysqli_insert_id($conn);

    foreach ($_SESSION['cart'] as $product_id => $item) {
        $quantity = $item['quantity'];
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity)
                             VALUES ('$order_id', '$product_id', '$quantity')");
        mysqli_query($conn, "UPDATE products SET stock = stock - $quantity WHERE product_id = '$product_id'");
    }

    mysqli_commit($conn);
    unset($_SESSION['cart']);
    header("Location: payment.php?order_id=$order_id");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<script>alert('Ralat semasa memproses pesanan: " . addslashes($e->getMessage()) . "'); window.location='cart.php';</script>";
    exit();
}
?>
