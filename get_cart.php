<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get username if logged in, otherwise use session ID
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$session_key = session_id();

try {
    // Prepare SQL statement - if logged in, get by username, otherwise by session
    if ($username) {
        // Return items that belong to this username OR items in the same session (guest items not yet migrated)
        $stmt = $conn->prepare("SELECT * FROM cart_items WHERE username = ? OR session_key = ? ORDER BY created_at DESC");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed', 'db_error' => $conn->error, 'server_session' => $session_key, 'server_username' => $username]);
            exit;
        }
        $stmt->bind_param("ss", $username, $session_key);
    } else {
        $stmt = $conn->prepare("SELECT * FROM cart_items WHERE session_key = ? ORDER BY created_at DESC");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed', 'db_error' => $conn->error, 'server_session' => $session_key, 'server_username' => $username]);
            exit;
        }
        $stmt->bind_param("s", $session_key);
    }

    // Execute the statement
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    $total = 0;
    
    // collect and dedupe by id (in case migration or duplicates exist)
    $seen = [];
    while ($row = $result->fetch_assoc()) {
        $id = intval($row['id']);
        if (isset($seen[$id])) continue;
        $seen[$id] = true;
        $items[] = [
            'id' => $id,
            'product_name' => $row['product_name'],
            'product_type' => $row['product_type'],
            'product_detail' => $row['product_detail'],
            'product_img' => $row['product_img'],
            'price' => floatval($row['price'])
        ];
        $total += floatval($row['price']);
    }

    echo json_encode([
        'success' => true,
        'items' => $items,
        'total' => $total,
        // helpful server-side debug info
        'server_session' => $session_key,
        'server_username' => $username,
        'returned_count' => count($items)
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>