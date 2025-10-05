<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Basic input validation
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  if (empty($username) || empty($email) || empty($password)) {
    echo "กรุณากรอกข้อมูลให้ครบถ้วน";
    exit;
  }

  // Check for existing username or email
  $checkSql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
  $checkStmt = $conn->prepare($checkSql);
  $checkStmt->bind_param("ss", $username, $email);
  $checkStmt->execute();
  $checkResult = $checkStmt->get_result();
  if ($checkResult && $checkResult->num_rows > 0) {
    echo "ชื่อผู้ใช้หรืออีเมลนี้มีผู้ใช้แล้ว";
    exit;
  }

  // NOTE: Storing plaintext passwords is insecure. The user requested disabling hashing.
  // Store the password as plain text (insecure) per request.
  $passwordPlain = $password;

  $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $username, $email, $passwordPlain);

  if ($stmt->execute()) {
    // Registration successful. Redirect to login page or auto-login.
    header("Location: index.php?registered=1");
    exit();
  } else {
    echo "เกิดข้อผิดพลาด: " . htmlspecialchars($conn->error);
  }
}
?>
