<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Gagal</title>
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
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      width: 350px;
      animation: fadeIn 0.6s ease;
    }

    h1 {
      color: #d32f2f;
      margin-bottom: 15px;
    }

    p {
      color: #555;
      margin-bottom: 25px;
    }

    .icon {
      font-size: 50px;
      margin-bottom: 15px;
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
    <div class="icon">❌</div>
    <h1>Pembayaran Dibatalkan</h1>
    <p>Sila cuba semula atau semak semula butiran pembayaran anda.</p>
    <a href="http://localhost/project%20fyp/cart.php" class="button">Kembali ke Troli</a>
  </div>
</body>
</html>
