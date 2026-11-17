<?php
session_start();
include('config.php');

// Jika user dah login, terus redirect ke homepage
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Escape untuk elak SQL Injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Semak user berdasarkan email
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Semak password hashed
        if (password_verify($password, $user['password'])) {
            // Simpan maklumat user ke session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
			$_SESSION['role'] = $user['role'];

            // Redirect ke homepage
            header("Location: index.php");
            exit;
        } else {
            $error = "Password tidak sah. Sila cuba lagi.";
        }
    } else {
        $error = "Tiada akaun dijumpai dengan emel tersebut.";
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SRI SEROJA AROMATICS - Login</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url("assets/images/background.jpg");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      background-attachment: fixed;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: white;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    .login-container h1 {
      text-align: center;
      color: #6c5ce7;
      margin-bottom: 24px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    label {
      font-weight: 500;
      color: #333;
    }

    input {
      padding: 10px;
      font-size: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: border-color 0.3s ease;
    }

    input:focus {
      border-color: #6c5ce7;
      outline: none;
    }

    .error {
      color: #b00020;
      font-size: 14px;
      text-align: center;
      margin-top: -8px;
      margin-bottom: 8px;
    }

    button {
      background-color: #6c5ce7;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #a29bfe;
    }

    .register-link {
      text-align: center;
      margin-top: 16px;
      font-size: 14px;
    }

    .register-link a {
      color: #6c5ce7;
      text-decoration: none;
      font-weight: bold;
    }

    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h1>Login ke SRI SEROJA AROMATICS</h1>

    <form action="login.php" method="post">
      <label for="email">Emel</label>
      <input type="email" name="email" id="email" required maxlength="255">

      <label for="password">Kata Laluan</label>
      <input type="password" name="password" id="password" required minlength="8">

      <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <button type="submit">Login</button>
    </form>

    <div class="register-link">
      Tiada akaun? <a href="register.php">Daftar di sini</a>
    </div>
  </div>
</body>
</html>
