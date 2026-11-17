<?php
include 'config.php'; // sambung ke database

// Pastikan order_id dihantar dari Stripe redirect
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran Sri Seroja Aromatics</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #d9b4f3, #c8b6ff);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-align: center;
        width: 350px;
        animation: fadeIn 0.6s ease;
    }

    h2 {
        color: #5a2d82;
        margin-bottom: 10px;
    }

    p {
        color: #555;
        margin-bottom: 25px;
    }

    .amount-box {
        background: #f3dff9;
        color: #3c1361;
        font-weight: bold;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 18px;
    }

    a.button {
        display: inline-block;
        background: #6a0dad;
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        transition: 0.3s;
    }

    a.button:hover {
        background: #4b0082;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>
<div class="container">
<?php
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);

    // Dapatkan maklumat order
    $order_query = "SELECT * FROM orders WHERE id = '$order_id'";
    $order_result = mysqli_query($conn, $order_query);
    $order = mysqli_fetch_assoc($order_result);

    if ($order) {
        // Simpan maklumat pembayaran ke table payments
        $amount = $order['total_amount'];
        $method = 'Stripe';
        $status = 'Success';

        $insert_payment = "INSERT INTO payments (order_id, amount, method, status, payment_date)
                           VALUES ('$order_id', '$amount', '$method', '$status', NOW())";
        mysqli_query($conn, $insert_payment);

        // Tambah data ke table delivery
        $address = 'Alamat pelanggan di sini'; 
        $insert_delivery = "INSERT INTO delivery (order_id, address, delivery_status, created_at)
                            VALUES ('$order_id', '$address', 'Pending', NOW())";
        mysqli_query($conn, $insert_delivery);

        // Kemaskini status order
        $update_order = "UPDATE orders SET payment_status='Paid', delivery_status='Processing' WHERE id='$order_id'";
        mysqli_query($conn, $update_order);

        echo "<h2>Pembayaran Berjaya!</h2>";
        echo "<p>Pesanan anda sedang diproses untuk penghantaran.</p>";
        echo "<div class='amount-box'>Jumlah Dibayar: RM" . number_format($amount, 2) . "</div>";
        echo "<a href='http://localhost/project%20fyp/status.php' class='button'>Lihat Status Penghantaran</a>";
    } else {
        echo "<h2>Ralat!</h2><p>Pesanan tidak dijumpai.</p>";
    }
} else {
    echo "<h2>Ralat!</h2><p>Tiada order_id diterima.</p>";
}
?>
</div>
</body>
</html>
