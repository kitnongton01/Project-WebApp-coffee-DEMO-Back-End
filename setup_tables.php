<?php
include('db_connect.php');

// Drop existing tables if they exist
$conn->query("DROP TABLE IF EXISTS order_items");
$conn->query("DROP TABLE IF EXISTS orders");

// Create orders table
$sql_create_orders = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method VARCHAR(50),
    total_amount DECIMAL(10, 2),
    status VARCHAR(50) DEFAULT 'completed'
)";

if ($conn->query($sql_create_orders) === TRUE) {
    echo "Table 'orders' created successfully<br>";
} else {
    echo "Error creating table 'orders': " . $conn->error . "<br>";
}

// Create order_items table
$sql_create_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    item_name VARCHAR(255) NOT NULL,
    quantity INT DEFAULT 1,
    price DECIMAL(10, 2),
    product_type VARCHAR(50),
    product_detail TEXT,
    product_img VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
)";

if ($conn->query($sql_create_order_items) === TRUE) {
    echo "Table 'order_items' created successfully<br>";
} else {
    echo "Error creating table 'order_items': " . $conn->error . "<br>";
}

$conn->close();
echo "Database setup completed!";
?>