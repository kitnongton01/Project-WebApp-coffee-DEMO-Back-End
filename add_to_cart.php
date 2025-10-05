<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get POST data
$product_name = $_POST['product_name'] ?? '';
$product_type = $_POST['product_type'] ?? ''; // hot/cold
$product_detail = $_POST['product_detail'] ?? '';
$product_img = $_POST['product_img'] ?? '';
$price = floatval($_POST['price'] ?? 0);

// Validate required fields
if (empty($product_name) || empty($product_type)) {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลสินค้าไม่ครบถ้วน']);
    exit;
}

// Validate price
if ($price <= 0) {
    echo json_encode(['success' => false, 'message' => 'ราคาสินค้าไม่ถูกต้อง']);
    exit;
}

// Add quantity with default value 1
$quantity = 1;

// Get username if logged in, otherwise use session ID
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$session_key = session_id();

try {
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO cart_items (session_key, username, product_name, product_type, product_detail, product_img, price, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    
    $stmt->bind_param("ssssssd", 
        $session_key,
        $username,
        $product_name,
        $product_type,
        $product_detail,
        $product_img,
        $price
    );

    // Execute the statement
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Item added to cart successfully',
            'item' => [
                'product_name' => $product_name,
                'product_type' => $product_type,
                'price' => $price,
                'id' => $conn->insert_id
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>