<?php
// update_status.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $update = "UPDATE orders SET status='$new_status' WHERE id=$id";
    mysqli_query($conn, $update);
    header("Location: update_status.php");
    exit;
}

$orders = mysqli_query($conn, "SELECT * FROM orders");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Kemaskini Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Kemaskini Status Penghantaran</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="order_id" class="form-label">Pilih Pesanan</label>
            <select name="order_id" class="form-select">
                <?php while($row = mysqli_fetch_assoc($orders)): ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['customer_name'] ?> - <?= $row['product_name'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status Baru</label>
            <select name="status" class="form-select">
                <option value="Pending">Pending</option>
                <option value="Processing">Processing</option>
                <option value="Shipped">Shipped</option>
                <option value="Delivered">Delivered</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Kemaskini</button>
    </form>
</body>
</html>
