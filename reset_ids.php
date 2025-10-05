<?php
include('db_connect.php');

// Safety: require explicit confirmation to run destructive actions
if (!isset($_GET['confirm']) || $_GET['confirm'] != '1') {
    echo "ต้องระบุพารามิเตอร์ confirm=1 เพื่อยืนยันการล้างข้อมูล (เช่น ?confirm=1)<br>";
    echo "การดำเนินการถูกยกเลิกเพื่อความปลอดภัย";
    exit;
}

// Disable foreign key checks to allow truncation of referenced tables
if (!$conn->query("SET FOREIGN_KEY_CHECKS=0")) {
    die("ไม่สามารถปิดการตรวจสอบ foreign key: " . $conn->error);
}

$errors = [];

// Truncate child tables first
$tables = ['order_items', 'cart_items', 'orders'];
foreach ($tables as $t) {
    if ($conn->query("TRUNCATE TABLE `$t`") === TRUE) {
        echo "ล้างข้อมูล $t สำเร็จ<br>";
    } else {
        $errors[] = "Error truncating $t: " . $conn->error;
        echo end($errors) . "<br>";
    }
}

// Reset auto_increment for the tables (TRUNCATE usually resets it, but keep for safety)
foreach ($tables as $t) {
    if ($conn->query("ALTER TABLE `$t` AUTO_INCREMENT = 1") === TRUE) {
        echo "รีเซ็ต AUTO_INCREMENT ของ $t เป็น 1 สำเร็จ<br>";
    } else {
        $errors[] = "Error resetting AUTO_INCREMENT for $t: " . $conn->error;
        echo end($errors) . "<br>";
    }
}

// Re-enable foreign key checks
if (!$conn->query("SET FOREIGN_KEY_CHECKS=1")) {
    $errors[] = "ไม่สามารถเปิดการตรวจสอบ foreign key: " . $conn->error;
    echo end($errors) . "<br>";
}

$conn->close();

if (empty($errors)) {
    echo "<br>การล้างข้อมูลและรีเซ็ต ID เสร็จสมบูรณ์!";
} else {
    echo "<br>เสร็จสิ้น แต่มีข้อผิดพลาดบางรายการ กรุณาตรวจสอบข้อความด้านบน";
}
?>