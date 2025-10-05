<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

// Get current user/session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$session_key = session_id();

if (!$username) {
    echo json_encode(['success' => false, 'message' => 'Please log in to checkout']);
    exit;
}

// Validate payment method
$allowed = ['cash', 'promptpay'];
$payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
if (empty($payment_method) || !in_array($payment_method, $allowed, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid or missing payment_method']);
    exit;
}

try {
    // Begin transaction
    $conn->begin_transaction();

    // Get cart items
    $stmt = $conn->prepare("SELECT * FROM cart_items WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    $total = 0;
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
        $total += floatval($row['price']);
    }

    if (count($items) === 0) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit;
    }

    // Insert into orders
    $orderStmt = $conn->prepare("INSERT INTO orders (username, payment_method, total_amount, status) VALUES (?, ?, ?, 'completed')");
    $orderStmt->bind_param('ssd', $username, $payment_method, $total);
    $orderStmt->execute();
    $order_id = $conn->insert_id;

    // Insert each item into order_items
    $oiStmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, quantity, price, product_type, product_detail, product_img) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $oiStmt->bind_param('isidsss', 
            $order_id, 
            $item['product_name'], 
            $item['quantity'], 
            $item['price'],
            $item['product_type'], 
            $item['product_detail'], 
            $item['product_img']
        );
        $oiStmt->execute();
    }

    // Clear cart
    $del = $conn->prepare("DELETE FROM cart_items WHERE username = ?");
    $del->bind_param('s', $username);
    $del->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'order_id' => $order_id]);
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Checkout error: ' . $e->getMessage()]);
    exit;
}

?>