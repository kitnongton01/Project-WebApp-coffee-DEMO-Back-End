<?php
session_start();
include('db_connect.php');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Do not change email per user request — keep the current email
    $new_username = trim($_POST['username'] ?? $username);
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate username change
    if ($new_username !== $username) {
        // check uniqueness
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM users WHERE username = ?");
        $check->bind_param('s', $new_username);
        $check->execute();
        $res = $check->get_result()->fetch_assoc();
        if ($res['cnt'] > 0) {
            $error_message = "ชื่อผู้ใช้ใหม่ถูกใช้งานแล้ว กรุณาเลือกชื่ออื่น";
        }
        $check->close();
    }

    // Validate password confirmation if password provided
    if (!isset($error_message) && !empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $error_message = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
        } elseif (strlen($new_password) < 6) {
            $error_message = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
        }
    }

    if (!isset($error_message)) {
        // Begin update
        try {
            $conn->begin_transaction();

            // Update username if changed (and migrate related tables)
            if ($new_username !== $username) {
                $uStmt = $conn->prepare("UPDATE users SET username = ? WHERE username = ?");
                $uStmt->bind_param('ss', $new_username, $username);
                if (!$uStmt->execute()) throw new Exception('ไม่สามารถอัปเดต username ผู้ใช้');

                // Update orders and cart_items to new username
                $oStmt = $conn->prepare("UPDATE orders SET username = ? WHERE username = ?");
                $oStmt->bind_param('ss', $new_username, $username);
                if (!$oStmt->execute()) throw new Exception('ไม่สามารถย้าย orders ไปยัง username ใหม่');

                $cStmt = $conn->prepare("UPDATE cart_items SET username = ? WHERE username = ?");
                $cStmt->bind_param('ss', $new_username, $username);
                if (!$cStmt->execute()) throw new Exception('ไม่สามารถย้าย cart_items ไปยัง username ใหม่');

                // update session username after successful commit
            }

            // Update password if provided
            if (!empty($new_password)) {
                // WARNING: Storing passwords in plaintext is insecure and not recommended.
                // The application will store the password exactly as provided per user request.
                // Consider using password_hash() and password_verify() for production systems.
                $pStmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
                $targetUser = ($new_username !== $username) ? $new_username : $username;
                $pStmt->bind_param('ss', $new_password, $targetUser);
                if (!$pStmt->execute()) throw new Exception('ไม่สามารถอัปเดตรหัสผ่านได้');
            }

            $conn->commit();

            // Update session username if changed
            if ($new_username !== $username) {
                $_SESSION['username'] = $new_username;
                $username = $new_username;
            }

            $success_message = "อัปเดตโปรไฟล์เรียบร้อยแล้ว";
        } catch (Exception $e) {
            $conn->rollback();
            $error_message = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
        }
    }
}

// Get current user information (email shown but not editable)
$stmt = $conn->prepare("SELECT email, username FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: #f6f6f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            color: #333;
        }

        .nav-bar {
            background-color: #7a5f57;
            padding: 14px 20px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .nav-bar .back-btn {
            color: #fff;
            text-decoration: none;
            font-weight: 600
        }

        .profile-form {
            max-width: 760px;
            margin: 30px auto;
            padding: 28px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }

        .profile-header {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 18px;
        }

        .avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(122, 95, 87, 0.12);
        }

        .profile-title {
            font-size: 1.4em;
            color: #7a5f57;
            margin: 0;
            font-weight: 700
        }

        .profile-sub {
            color: #666;
            margin: 2px 0 0 0
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e6e6e6;
            border-radius: 8px;
            box-sizing: border-box;
            background: #fafafa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d1bfb7;
            box-shadow: 0 0 0 3px rgba(122, 95, 87, 0.06)
        }

        .btn-update {
            background: #7a5f57;
            color: #fff;
            padding: 12px 18px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            cursor: pointer
        }

        .btn-update:hover {
            background: #6d5048
        }

        .message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px
        }

        .success {
            background: #e9f6ef;
            color: #1f6f3a;
            border: 1px solid #d9efd5
        }

        .error {
            background: #fdecea;
            color: #8a1f1f;
            border: 1px solid #f5c7c7
        }

        .profile-form {
            max-width: 760px;
            margin: 60px auto;
            /* เพิ่มระยะบน-ล่างและกึ่งกลางแนวนอน */
            padding: 28px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }

        .profile-header {
            display: flex;
            gap: 16px;
            align-items: center;
            justify-content: center;
            /* จัดกึ่งกลางแนวนอน */
            margin-bottom: 18px;
            text-align: center;
            /* ให้ข้อความอยู่กึ่งกลางด้วย */
            flex-direction: column;
            /* วางอวาตาร์บนชื่อ เพื่อความกึ่งกลางที่ชัดเจน */
        }

        .avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(122, 95, 87, 0.12);
            margin-bottom: 10px;
            /* ช่องว่างระหว่างอวาตาร์กับข้อความ */
        }

        .profile-title {
            font-size: 1.4em;
            color: #7a5f57;
            margin: 0;
            font-weight: 700;
        }

        .profile-sub {
            color: #666;
            margin: 6px 0 0 0;
        }

        /* จัดปุ่มให้กึ่งกลาง */
        .actions {
            margin-top: 10px;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: center;
            /* กึ่งกลางแนวนอน */
        }


        @media (max-width:720px) {
            .form-grid {
                grid-template-columns: 1fr
            }

            .profile-form {
                margin: 18px;
                padding: 18px
            }
        }
    </style>
</head>

<body>
    <!-- <div class="nav-bar">
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="index.php" class="back-btn">← หน้าหลัก</a>
        </div>
        <div style="font-weight:600">แก้ไขโปรไฟล์</div>
    </div> -->

    <div class="profile-form">
        <div class="profile-header">
            <img src="img/หน้าแรก/USER.png" alt="avatar" class="avatar">
            <div>
                <h3 class="profile-title">แก้ไขโปรไฟล์ของฉัน</h3>
                <div class="profile-sub">จัดการข้อมูลบัญชีของคุณที่นี่</div>
            </div>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_data['username'] ?? $username); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email (ไม่สามารถเปลื่ยนได้)</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" readonly>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="เว้นว่างถ้าไม่ต้องการเปลี่ยน">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="ยืนยันรหัสผ่านใหม่">
                </div>
            </div>

            <div style="margin-top:10px;display:flex;gap:10px;align-items:center;">
                <button type="submit" class="btn-update">บันทึกการเปลี่ยนแปลง</button>
                <a href="index.php" style="color:#7a5f57;text-decoration:none;font-weight:600; margin-left: 76px">ยกเลิก</a>
            </div>
        </form>
    </div>
</body>

</html>