<?php
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Dapatkan peranan pengguna
$user_query = mysqli_query($conn, "SELECT role FROM users WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_role = $user_data['role'] ?? 'user';

// Jika admin tekan butang "Update Status"
if (isset($_POST['update_status']) && $user_role === 'admin') {
    $delivery_id = mysqli_real_escape_string($conn, $_POST['delivery_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

    $update_query = "
        UPDATE delivery 
        SET delivery_status = '$new_status', updated_at = NOW()
        WHERE delivery_id = '$delivery_id'
    ";
    mysqli_query($conn, $update_query);
}

// Query utama
if ($user_role === 'admin') {
    // Admin boleh lihat semua data
    $query = "
        SELECT 
            d.delivery_id,
            d.delivery_status,
            d.updated_at,
            o.id AS order_id,
            o.user_id,
            o.total_amount,
            o.payment_status,
            u.fullname AS customer_name
        FROM delivery d
        JOIN orders o ON d.order_id = o.id
        JOIN users u ON o.user_id = u.user_id
        ORDER BY d.updated_at DESC
    ";
} else {
    // User hanya lihat pesanan sendiri
    $query = "
        SELECT 
            d.delivery_id,
            d.delivery_status,
            d.updated_at,
            o.id AS order_id,
            o.user_id,
            o.total_amount,
            o.payment_status
        FROM delivery d
        JOIN orders o ON d.order_id = o.id
        WHERE o.user_id = '$user_id'
        ORDER BY d.updated_at DESC
    ";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Status Penghantaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: linear-gradient(to right, #a18cd1, #fbc2eb);
        font-family: 'Segoe UI', sans-serif;
        color: #333;
        background-image: url("assets/images/background1.jpeg");
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        background-attachment: fixed;
        padding-top: 80px;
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

    h2.status-title {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: white;
        padding: 15px 25px;
        border-radius: 12px;
        font-size: 2rem;
        font-weight: 700;
        text-align: center;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        margin-bottom: 30px;
        position: relative;
    }

    h2.status-title::before {
        content: "🚚 ";
        font-size: 1.8rem;
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
    }

    .table {
        background-color: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .table th {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: white;
        text-align: center;
        font-weight: bold;
    }

    .table td {
        vertical-align: middle;
        text-align: center;
        font-weight: 500;
    }

    td.pending { background-color: #fff3cd; color: #856404; }
    td.shipped { background-color: #d1ecf1; color: #0c5460; }
    td.delivered { background-color: #d4edda; color: #155724; }
    td.cancelled { background-color: #f8d7da; color: #721c24; }

    .btn-update {
        background-color: #2575fc;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 8px;
        transition: 0.3s;
    }
    .btn-update:hover { background-color: #6a11cb; }

    select.form-select {
        display: inline-block;
        width: auto;
        min-width: 120px;
        margin-right: 10px;
    }

    @media (max-width: 768px) {
        h2.status-title { font-size: 1.5rem; padding: 12px 20px; }
        .table th, .table td { font-size: 0.9rem; padding: 8px; }
    }
    </style>
</head>
<body>

    <h2 class="status-title">Status Penghantaran</h2>

    <div class="container">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <?php if ($user_role === 'admin'): ?>
                        <th>Nama Pelanggan</th>
                    <?php endif; ?>
                    <th>ID Pesanan</th>
                    <th>Jumlah (MYR)</th>
                    <th>Status Pembayaran</th>
                    <th>Status Penghantaran</th>
                    <th>Kemaskini Terakhir</th>
                    <?php if ($user_role === 'admin'): ?>
                        <th>Tindakan</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <?php if ($user_role === 'admin'): ?>
                                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <?php endif; ?>
                            <td><?= htmlspecialchars($row['order_id']) ?></td>
                            <td><?= number_format($row['total_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($row['payment_status']) ?></td>
                            <td class="<?= strtolower($row['delivery_status']) ?>">
                                <?= htmlspecialchars($row['delivery_status']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['updated_at']) ?></td>

                            <?php if ($user_role === 'admin'): ?>
                                <td>
                                    <form method="POST" style="display:inline-block;">
                                        <input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
                                        <select name="new_status" class="form-select form-select-sm">
                                            <option value="Pending" <?= $row['delivery_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="Shipped" <?= $row['delivery_status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                            <option value="Delivered" <?= $row['delivery_status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                            <option value="Cancelled" <?= $row['delivery_status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn-update">Kemaskini</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $user_role === 'admin' ? 7 : 5 ?>" class="text-center">
                            Tiada data penghantaran ditemui.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php include 'footer.php'; ?>
