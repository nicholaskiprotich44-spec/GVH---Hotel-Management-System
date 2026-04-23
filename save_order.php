<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]));
}

// Get raw POST data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validate required fields
if (empty($data['items']) || !is_array($data['items'])) {
    die(json_encode([
        'status' => 'error',
        'message' => 'No items in order'
    ]));
}

// Calculate total if not provided
if (!isset($data['total'])) {
    $data['total'] = array_reduce($data['items'], function($sum, $item) {
        return $sum + ($item['price'] * $item['quantity']);
    }, 0);
}

// Prepare the SQL statement
$sql = "INSERT INTO `order-items` 
        (items, total, customer_name, customer_email, order_date, status) 
        VALUES (:items, :total, :customer_name, :customer_email, :order_date, :status)";

try {
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bindParam(':items', json_encode($data['items']));
    $stmt->bindParam(':total', $data['total']);
    $stmt->bindParam(':customer_name', $data['customer_name'] ?? null);
    $stmt->bindParam(':customer_email', $data['customer_email'] ?? null);
    $stmt->bindParam(':order_date', $data['order_date'] ?? date('Y-m-d H:i:s'));
    $stmt->bindParam(':status', $data['status'] ?? 'pending');
    
    // Execute the query
    $stmt->execute();
    
    // Return success response
    echo json_encode([
        'status' => 'success',
        'message' => 'Order saved successfully',
        'order_id' => $conn->lastInsertId(),
        'total' => $data['total']
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error saving order: ' . $e->getMessage(),
        'error_details' => $e->errorInfo
    ]);
}
?>