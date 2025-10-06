<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

// Get username if logged in, otherwise use session ID
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$session_key = session_id();

try {
    // Prepare SQL statement - verify ownership before deleting
    if ($username) {
        // If the user is logged in, allow deletion of items that belong to their account
        // OR items that were added in the same session (guest items shown after login)
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND (username = ? OR session_key = ?)");
        $stmt->bind_param("iss", $id, $username, $session_key);
    } else {
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND session_key = ?");
        $stmt->bind_param("is", $id, $session_key);
    }

    // Execute the statement
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Item not found or not authorized']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>