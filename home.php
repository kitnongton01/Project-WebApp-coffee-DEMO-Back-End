<?php
session_start();
if (!isset($_SESSION['username'])) {
  header('Location: index.php');
  exit();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Home</title>
</head>
<body>
  <h1>ยินดีต้อนรับ, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
  <p><a href="logout.php">ออกจากระบบ</a></p>
</body>
</html>
