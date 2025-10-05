<?php
session_start();
include('db_connect.php');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Handle delete request
if (isset($_POST['delete_order']) && isset($_POST['order_id'])) {
    try {
        $conn->begin_transaction();
        
        $order_id = intval($_POST['order_id']);
        $username = $_SESSION['username'];
        
        // Delete order items first (due to foreign key constraint)
        $delete_items = $conn->prepare("DELETE FROM order_items WHERE order_id = ? AND EXISTS (SELECT 1 FROM orders WHERE order_id = ? AND username = ?)");
        $delete_items->bind_param('iis', $order_id, $order_id, $username);
        $delete_items->execute();
        
        // Then delete the order
        $delete_order = $conn->prepare("DELETE FROM orders WHERE order_id = ? AND username = ?");
        $delete_order->bind_param('is', $order_id, $username);
        $delete_order->execute();
        
        $conn->commit();
        
        header('Location: order_history.php?deleted=1');
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $error_message = "ไม่สามารถลบรายการได้: " . $e->getMessage();
    }
}

$username = $_SESSION['username'];

// Fetch order history with proper JOIN
$query = "SELECT oi.*, o.order_date, o.payment_method, o.status, o.total_amount 
          FROM orders o 
          LEFT JOIN order_items oi ON o.order_id = oi.order_id 
          WHERE o.username = ? 
          ORDER BY o.order_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];

while ($row = $result->fetch_assoc()) {
    $order_id = $row['order_id'];
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            'order_date' => $row['order_date'],
            'payment_method' => $row['payment_method'],
            'status' => $row['status'],
            'total_amount' => floatval($row['total_amount']),
            'items' => []
        ];
    }
    if ($row['item_name']) {
        // ensure numeric values for price and quantity
        $row['price'] = isset($row['price']) ? floatval($row['price']) : 0.0;
        $row['quantity'] = isset($row['quantity']) ? intval($row['quantity']) : 1;
        $orders[$order_id]['items'][] = $row;
    }
}

// Post-process orders: if some items have price 0, compute fallback per-item totals
foreach ($orders as $oid => &$o) {
    $orderTotal = isset($o['total_amount']) ? floatval($o['total_amount']) : 0.0;
    $sumItemValues = 0.0;
    $totalQty = 0;
    foreach ($o['items'] as $it) {
        $sumItemValues += $it['price'] * $it['quantity'];
        $totalQty += $it['quantity'];
    }

    // If DB-stored item totals sum to zero but order total exists, distribute order total across items proportionally by quantity
    if ($sumItemValues <= 0.0 && $orderTotal > 0 && $totalQty > 0) {
        foreach ($o['items'] as $k => $it) {
            $share = ($it['quantity'] / $totalQty) * $orderTotal;
            // store a computed_display_price per item for rendering (price * qty equivalent)
            $orders[$oid]['items'][$k]['computed_total'] = round($share, 2);
            // also set a computed_unit_price for clarity
            $orders[$oid]['items'][$k]['computed_unit_price'] = round($share / max(1, $it['quantity']), 2);
        }
    } else {
        // normal case: use price * qty as computed_total
        foreach ($o['items'] as $k => $it) {
            $orders[$oid]['items'][$k]['computed_total'] = round($it['price'] * $it['quantity'], 2);
            $orders[$oid]['items'][$k]['computed_unit_price'] = round($it['price'], 2);
        }
    }
}
unset($o);
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Thai:wght@300;400;500;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .nav-bar {
            background-color: #7a5f57;
            padding: 15px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-bar h2 {
            margin: 0;
        }
        .nav-bar .back-btn {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 20px 0;
        }
        .order-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .order-header {
            background: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .order-content {
            padding: 15px;
        }
        .order-items {
            margin: 15px 0;
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding-bottom: 15px;
        }
        .order-item {
            min-width: 200px;
            max-width: 200px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .item-image {
            width: 100%;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
        }
        .item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .order-footer {
            background: #f8f9fa;
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .status-badge {
            background: #4CAF50;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
        }
        .delete-btn:hover {
            background: #c82333;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .confirm-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .confirm-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            width: 90%;
            text-align: center;
        }
        .confirm-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        .confirm-buttons button {
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .confirm-delete {
            background: #dc3545;
            color: white;
        }
        .confirm-cancel {
            background: #6c757d;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .empty-state img {
            width: 120px;
            margin-bottom: 20px;
        }
        .back-to-menu {
            display: inline-block;
            background: #7a5f57;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Confirmation Dialog -->
    <div class="confirm-dialog" id="confirmDialog">
        <div class="confirm-content">
            <h3>ยืนยันการลบ</h3>
            <p>คุณต้องการลบประวัติการสั่งซื้อนี้ใช่หรือไม่?</p>
            <p>การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
            <div class="confirm-buttons">
                <button class="confirm-cancel" onclick="hideConfirmDialog()">ยกเลิก</button>
                <button class="confirm-delete" id="confirmDeleteBtn">ลบ</button>
            </div>
        </div>
    </div>

    <div class="nav-bar">
        <h2>ประวัติการสั่งซื้อ</h2>
        <a href="index.php" class="back-btn">
            <span>←</span> กลับสู่หน้าหลัก
        </a>
    </div>

    <div class="container">
        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">
                ลบรายการสั่งซื้อเรียบร้อยแล้ว
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <img src="https://icons.veryicon.com/png/o/miscellaneous/icondian/icon-order-1.png" alt="No orders">
                <h3>ยังไม่มีประวัติการสั่งซื้อ</h3>
                <p>เริ่มต้นสั่งเครื่องดื่มอร่อยๆ ได้เลย</p>
                <a href="Menu.php" class="back-to-menu">ไปที่เมนู</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order_id => $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <div>
                                    <strong>คำสั่งซื้อ #<?php echo htmlspecialchars($order_id); ?></strong>
                                    <div style="color: #666; font-size: 0.9em; margin-top: 5px;">
                                        <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?>
                                    </div>
                                </div>
                                <span class="status-badge"><?php echo htmlspecialchars($order['status']); ?></span>
                            </div>
                            <div style="color: #666; margin-top: 10px;">
                                ชำระผ่าน: <?php echo $order['payment_method'] === 'cash' ? 'เงินสด' : 'พร้อมเพย์'; ?>
                            </div>
                        </div>
                        
                        <div class="order-content">
                            <div class="order-items">
                                <?php foreach ($order['items'] as $item): ?>
                                    <div class="order-item">
                                        <img src="<?php echo htmlspecialchars($item['product_img']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                                             class="item-image">
                                        <div class="item-details">
                                            <div><strong><?php echo htmlspecialchars($item['item_name']); ?></strong></div>
                                            <div style="color: #666;"><?php echo htmlspecialchars($item['product_type']); ?></div>
                                            <?php if (!empty($item['product_detail'])): ?>
                                                <div style="color: #999; font-size: 0.9em;">
                                                    <?php echo htmlspecialchars($item['product_detail']); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div style="margin-top: auto; text-align: center;">
                                                <div style="color: #666; font-size: 0.9em; margin-bottom: 3px;">
                                                    จำนวน: <?php echo $item['quantity']; ?>
                                                </div>
                                                <div style="color: #c44; font-weight: bold;">
                                                    ฿<?php echo number_format(isset($item['computed_total']) ? $item['computed_total'] : ($item['price'] * $item['quantity']), 2); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="order-footer">
                            <div style="font-weight: bold;">
                                ยอดรวม: ฿<?php echo number_format($order['total_amount'], 2); ?>
                            </div>
                            <button class="delete-btn" onclick="showConfirmDialog(<?php echo $order_id; ?>)">
                                ลบรายการ
                            </button>
                            <form id="deleteForm<?php echo $order_id; ?>" method="POST" style="display: none;">
                                <input type="hidden" name="delete_order" value="1">
                                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showConfirmDialog(orderId) {
            const dialog = document.getElementById('confirmDialog');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            
            dialog.style.display = 'flex';
            
            // Update confirm button click handler
            confirmBtn.onclick = function() {
                document.getElementById('deleteForm' + orderId).submit();
            };
        }

        function hideConfirmDialog() {
            document.getElementById('confirmDialog').style.display = 'none';
        }

        // Close dialog when clicking outside
        document.getElementById('confirmDialog').addEventListener('click', function(e) {
            if (e.target === this) {
                hideConfirmDialog();
            }
        });
    </script>
</body>
</html>