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

// Fetch all spa services from the database
$stmt = $conn->query("SELECT * FROM spa_services");
$spaServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spa Services - Hotel Name</title>
    <link rel="stylesheet" href="styles0100.css">
</head>
<body>
    <header>
        <h1>Spa and Wellness</h1>
        <p>Book a session now and get the best services from our hotel</p>
    </header>
    <main>
        <!-- Spa Services Section -->
        <div class="menu-items">
            <?php if (empty($spaServices)): ?>
                <p>No spa services available.</p>
            <?php else: ?>
                <?php foreach ($spaServices as $service): ?>
                    <div class="menu-item">
                        <img src="<?php echo htmlspecialchars($service['ImageURL']); ?>" alt="<?php echo htmlspecialchars($service['ServiceName']); ?>">
                        <h3><?php echo htmlspecialchars($service['ServiceName']); ?></h3>
                        <p><?php echo htmlspecialchars($service['Description']); ?></p>
                        <p class="price">Ksh <?php echo number_format($service['Price'], 2); ?> per person</p>
                        <button onclick="addToCart('<?php echo htmlspecialchars($service['ServiceName']); ?>', <?php echo $service['Price']; ?>)">Add to Cart</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Cart Section -->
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