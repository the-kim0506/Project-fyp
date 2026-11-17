<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html?error=Please+log+in');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>User Dashboard</title></head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
  <p>You are logged in to SRI SEROJA AROMATICS.</p>
  <p><a href="logout.php">Log out</a></p>
</body>
</html>
