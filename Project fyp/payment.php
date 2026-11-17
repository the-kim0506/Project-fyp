<?php
session_start();
include 'config.php';
require 'vendor/autoload.php'; 

\Stripe\Stripe::setApiKey('sk_test_51SHNU2PTCQa5bBJJB6ysxJafgIJESDk3kLC2cxn3DYlYsCWsPN8FQDCzPnyrcIqRMNQOzgxIpEJoA875YZ8oTZyH00xnQ4LuFy'); 

// Ambil order_id dari URL
if (!isset($_GET['order_id'])) {
    die("Ralat: Tiada ID pesanan.");
}
$order_id = $_GET['order_id'];

// Ambil jumlah dari database
$result = mysqli_query($conn, "SELECT total_amount FROM orders WHERE id='$order_id'");
if (!$result || mysqli_num_rows($result) == 0) {
    die("Ralat: Pesanan tidak dijumpai.");
}
$order = mysqli_fetch_assoc($result);
$total = $order['total_amount'] * 100; // Stripe guna sen

// Cipta sesi pembayaran Stripe
$session = \Stripe\Checkout\Session::create([
  'payment_method_types' => ['card'],
  'line_items' => [[
    'price_data' => [
      'currency' => 'myr',
      'product_data' => ['name' => 'Pesanan #' . $order_id],
      'unit_amount' => $total,
    ],
    'quantity' => 1,
  ]],
  'mode' => 'payment',
  'success_url' => 'http://localhost/project%20fyp/payment_success.php?order_id=' . $order_id,
  'cancel_url'  => 'http://localhost/project%20fyp/payment_failed.php?order_id=' . $order_id,
]);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Pembayaran Stripe</title>
  <script src="https://js.stripe.com/v3/"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #cbb4ff, #f3e5f5);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .payment-container {
      background: #fff;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      text-align: center;
      width: 400px;
    }

    .payment-container h2 {
      color: #4a148c;
      margin-bottom: 20px;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .amount-box {
      background: #f3e5f5;
      border-radius: 10px;
      padding: 15px;
      font-size: 1.2rem;
      color: #4a148c;
      margin-bottom: 25px;
      font-weight: 600;
    }

    #checkout-button {
      background: #6c5ce7;
      color: #fff;
      padding: 14px 28px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    #checkout-button:hover {
      background: #a29bfe;
      transform: scale(1.05);
    }

    footer {
      margin-top: 30px;
      font-size: 0.9rem;
      color: #666;
    }
  </style>
</head>

<body>
  <div class="payment-container">
    <h2>Pembayaran Sri Seroja Aromatics</h2>

    <div class="amount-box">
      Jumlah perlu dibayar:
      <br><strong>RM<?php echo number_format($order['total_amount'], 2); ?></strong>
    </div>

    <button id="checkout-button">💳 Teruskan Pembayaran</button>
  </div>

  <script>
    const stripe = Stripe("pk_test_51SHNU2PTCQa5bBJJEFaeyzeYn0uwDBj4aLPApm2HEiJLt6ELJMWxao72bX4YzLE8igEc67Ftnt5xewc0bgowkx8W003aB2dfSc");

    document.getElementById("checkout-button").addEventListener("click", () => {
      stripe.redirectToCheckout({ sessionId: "<?php echo $session->id; ?>" });
    });
  </script>
</body>
</html>
