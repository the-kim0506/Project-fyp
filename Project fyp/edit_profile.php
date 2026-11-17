<?php
include('config.php');
session_start();

// Semak jika user belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari database
$result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$user_id'");
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape input untuk elak SQL injection
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Kemas kini data user dalam database
    mysqli_query($conn, "UPDATE users 
                         SET fullname='$fullname', 
                             email='$email', 
                             address='$address', 
                             phone='$phone' 
                         WHERE user_id='$user_id'");

    // Kemas kini session supaya header.php ikut berubah
    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $phone;
    $_SESSION['address'] = $address;

    echo "<script>alert('Profile updated successfully!'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #cfa1ff, #f4c2ff);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}
.form-box {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  width: 400px;
}
h2 {
  text-align: center;
  color: #5b2db1;
  margin-bottom: 20px;
}
input, textarea, button {
  width: 100%;
  padding: 10px;
  margin-top: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
  box-sizing: border-box;
}
button {
  background: #7b35c8;
  color: white;
  border: none;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
  margin-top: 15px;
}
button:hover {
  background: #5b2db1;
}
label {
  font-weight: 500;
  color: #333;
}
</style>
</head>
<body>
<div class="form-box">
  <h2>Edit Profile</h2>
  <form method="POST">
    <label>Full Name</label>
    <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

    <label>Address</label>
    <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>

    <button type="submit">Update</button>
  </form>
</div>
</body>
</html>
