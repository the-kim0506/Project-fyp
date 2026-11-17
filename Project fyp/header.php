<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="admin_stock.php" style="color:white; margin-left:15px; background:rgba(255,255,255,0.2);">
        <i class="fa-solid fa-boxes-stacked"></i> Tambah Stok Produk
    </a>
<?php endif; ?>

<!DOCTYPE html>
<html lang="ms">
<head>
<style>
/* Header Styling */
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

/* Title Styling */
header h1 {
    font-family: 'Segoe UI', sans-serif;
    font-size: 2.5rem;
    margin-bottom: 10px;
    letter-spacing: 1px;
}

/* Navigation Styling */
nav {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 10px;
}

nav a {
    color: white;
    font-weight: bold;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 30px;
    transition: background 0.3s ease, transform 0.2s ease;
    background: rgba(255, 255, 255, 0.1);
}

nav a:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.05);
}

/* Cart Icon Styling */
nav a i {
    margin-right: 5px;
}

/* Welcome Text */
.nav-right span {
    font-weight: bold;
}
</style>

<meta charset="UTF-8">
<title>Sri Seroja Aromatics</title>
<link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<header>
    <h1>Sri Seroja Aromatics</h1>

    <nav>
        <div class="nav-left">
            <a href="index.php"><strong>Home</strong></a>
            <a href="brands.php"><strong>Brands</strong></a>
            <a href="shops.php"><strong>Shop</strong></a>
            <a href="about.php"><strong>About</strong></a>
            <a href="contact.php"><strong>Contact</strong></a>
        </div>

        <div class="nav-right">
            <a href="cart.php"><i class="fa-solid fa-cart-shopping me-1"></i> <strong>Add to cart</strong></a>
            <a href="status.php"><strong>Delivery Status</strong></a>
        </div>
    </nav>

    <nav>
        <div class="nav-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <!-- 🔹 Butang khas untuk admin -->
                    <a href="admin_stock.php" style="color:white; margin-left:15px; background:rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-boxes-stacked"></i> Tambah Stok Produk
                    </a>
                <?php endif; ?>

                <a href="edit_profile.php" style="color:white; margin-left:15px;">Edit Profile</a>
                <a href="logout.php" style="color:white; margin-left:15px;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="color:white; margin-right:15px;">Login</a>
                <a href="register.php" style="color:white;">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main class="container mt-4">
