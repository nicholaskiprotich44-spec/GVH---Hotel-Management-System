<?php
session_start();
$host = 'localhost';
$dbname = 'order';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['items']) || !isset($data['total']) || !isset($data['email'])) {
    echo json_encode(["success" => false, "message" => "Invalid order data."]);
    exit;
}

$email = $data['email'];
$items = $data['items'];
$total = (float)$data['total'];

try {
    // Insert order details into the orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_email, total_price, order_status) VALUES (:email, :total, 'Pending')");
    $stmt->execute(['email' => $email, 'total' => $total]);

    // Get the last inserted order ID
    $order_id = $conn->lastInsertId();

    // Insert each item into the order_items table
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, item_price, item_quantity) VALUES (:order_id, :name, :price, :quantity)");

    foreach ($items as $item) {
        $stmt->execute([
            'order_id' => $order_id,  // Use the order ID as a reference
            'name' => $item['name'], 
            'price' => (float)$item['price'],
            'quantity' => (int)$item['quantity']
        ]);
    }

    echo json_encode(["success" => true, "message" => "Order placed successfully!"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}
?>
