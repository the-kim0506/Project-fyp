<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    // Escape input
    $fullname = mysqli_real_escape_string($conn, $fullname);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);
    $phone = mysqli_real_escape_string($conn, $phone);

    // --- SEMAKAN VALIDASI ---
    if ($password !== $confirm) {
        echo "<script>alert('Password dan Confirm Password tidak sama!'); window.history.back();</script>";
        exit;
    }

    // Semak jika email sudah wujud
    $check_query = "SELECT user_id FROM users WHERE email = '$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Email ini sudah didaftarkan!'); window.history.back();</script>";
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Masukkan ke DB
    $query = "INSERT INTO users (fullname, email, password, address, phone)
              VALUES ('$fullname', '$email', '$hashed_password', '$address', '$phone')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran berjaya! Sila login.'); window.location='login.php';</script>";
        exit;
    } else {
        echo "<script>alert('Ralat: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akaun - SRI SEROJA AROMATICS</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #cfa1ff, #f4c2ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .register-container {
      background: white;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      width: 400px;
      text-align: center;
    }

    h2 {
      color: #5b2db1;
      margin-bottom: 25px;
      font-weight: 700;
      font-size: 24px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      text-align: left;
      font-weight: 500;
      color: #444;
    }

    input, textarea {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
      transition: 0.3s;
    }

    input:focus, textarea:focus {
      border-color: #7b35c8;
      outline: none;
      box-shadow: 0 0 5px rgba(123, 53, 200, 0.3);
    }

    .form-row {
      display: flex;
      gap: 10px;
    }

    .form-row input {
      flex: 1;
    }

    button {
      background-color: #7b35c8;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #5b2db1;
    }

    .go-button {
      background-color: #e0e0e0;
      color: #5b2db1;
      border: none;
      padding: 10px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      margin-top: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    .go-button:hover {
      background-color: #d0c0ff;
    }

    p {
      margin-top: 15px;
      font-size: 14px;
      color: #444;
    }

    a {
      color: #7b35c8;
      font-weight: 600;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>SRI SEROJA AROMATICS</h2>

    <form action="register.php" method="POST">
      <label for="fullname">Nama Penuh</label>
      <input type="text" id="fullname" name="fullname" required>

      <label for="email">Emel</label>
      <input type="email" id="email" name="email" required>

      <div class="form-row">
        <div style="flex:1;">
          <label for="password">Kata Laluan</label>
          <input type="password" id="password" name="password" required minlength="8">
        </div>
        <div style="flex:1;">
          <label for="confirm">Sahkan Kata Laluan</label>
          <input type="password" id="confirm" name="confirm" required minlength="8">
        </div>
      </div>

      <label for="phone">No. Telefon (Opsyenal)</label>
      <input type="text" id="phone" name="phone">

      <label for="address">Alamat (Opsyenal)</label>
      <textarea id="address" name="address" rows="3"></textarea>

      <button type="submit">Daftar Akaun</button>
    </form>

    <button type="button" class="go-button" onclick="window.location.href='index.php'">Pergi ke Laman Utama</button>

    <p>Sudah ada akaun? <a href="login.php">Login di sini</a></p>
  </div>
</body>
</html>
