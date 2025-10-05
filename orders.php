<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

$username = $_SESSION['username'];

// Fetch orders for this user
$stmt = $conn->prepare("SELECT * FROM orders WHERE username = ? ORDER BY created_at DESC");
$stmt->bind_param('s', $username);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ประวัติการสั่งซื้อ</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="Main">
        <h2 style="padding:20px 16px;">ประวัติการสั่งซื้อของ <?php echo htmlspecialchars($username); ?></h2>
        <div style="padding:0 16px 80px 16px;">
            <?php if (empty($orders)): ?>
                <p>ยังไม่มีคำสั่งซื้อ</p>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div style="border:1px solid #eee;padding:12px;margin-bottom:12px;border-radius:6px;">
                        <div style="font-weight:600;">Order #<?php echo $order['id']; ?> — <?php echo $order['created_at']; ?></div>
                            <div>ยอดรวม (บันทึก): <?php echo number_format($order['total_price'],2); ?> บาท</div>
                            <div>ช่องทางชำระ: <?php echo htmlspecialchars($order['payment_method']); ?></div>
                        <div style="margin-top:8px;">
                            <strong>รายการ:</strong>
                            <ul>
                                <?php
                                $oi = $conn->prepare('SELECT * FROM order_items WHERE order_id = ?');
                                $oi->bind_param('i', $order['id']);
                                $oi->execute();
                                $rows = $oi->get_result();
                                $sum = 0;
                                while ($r = $rows->fetch_assoc()) {
                                    $sum += floatval($r['price']);
                                    echo '<li>' . htmlspecialchars($r['product_name']) . ' - ' . htmlspecialchars($r['product_type']) . ' - ' . number_format($r['price'],2) . ' บาท</li>';
                                }
                                echo '<li style="font-weight:600;">ผลรวมรายการ: ' . number_format($sum,2) . ' บาท</li>';
                                ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>