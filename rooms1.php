<?php
// Database connection
$host = 'localhost';
$dbname = 'registration';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch all rooms from the database
$stmt = $conn->query("SELECT * FROM rooms");
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Service - Hotel Name</title>
    <link rel="stylesheet" href="styles045.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Room Service</h1>
        <p>Make your bookings on our spacious rooms</p>
    </header>
    <main>
        <!-- Menu Section -->
        <div class="menu-items">
            <?php if (empty($rooms)): ?>
                <p>No rooms available.</p>
            <?php else: ?>
                <?php foreach ($rooms as $room): ?>
                    <div class="menu-item">
                        <img src="<?php echo htmlspecialchars($room['ImageURL']); ?>" alt="<?php echo htmlspecialchars($room['RoomName']); ?>">
                        <h3><?php echo htmlspecialchars($room['RoomName']); ?></h3>
                        <p><?php echo htmlspecialchars($room['Description']); ?></p>
                        <p class="price">Ksh <?php echo number_format((float)$room['Price'], 2); ?> per day</p>
                        <button onclick="addToCart('<?php echo htmlspecialchars($room['RoomName']); ?>', <?php echo (float)$room['Price']; ?>)">Add to Cart</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Cart Section -->
        <div>
            <div class="cart-container">
                <a href="#" class="cart-button" id="cartButton" onclick="viewCart()">
                    <span class="cart-icon">🛒</span>
                    <span class="cart-text">View Cart</span>
                    <span class="item-count" id="itemCount">0</span>
                </a>
            </div>
            <!-- Back Section -->
            <div class="back-container">
                <button class="back-button" onclick="window.location.href='index123.php#services'">Back</button>
            </div>
        </div>

        <!-- Cart Modal -->
        <div id="cartModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeCart()">&times;</span>
                <h2>Your Cart</h2>
                <div id="cart-items"></div>
                <p>Total: Ksh <span id="total">0.00</span></p>
                <button onclick="placeOrder()">Place Order</button>
            </div>
        </div>
    </main>
    <script src="script045.js"></script>
</body>
</html>
