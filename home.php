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

// Fetch all gym services from the database
$stmt = $conn->query("SELECT * FROM gym_services");
$gymServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym and Fitness</title>
    <link rel="stylesheet" href="styles100.css">
</head>
<body>
    <main>
        <header>
            <h1>Gym and Fitness</h1>
            <h4>Open from 04:00hours to 21:00hours</h4>
        </header>

        <!-- Gym Services Section -->
        <div class="menu-items">
            <?php if (empty($gymServices)): ?>
                <p>No gym services available.</p>
            <?php else: ?>
                <?php foreach ($gymServices as $service): ?>
                    <div class="menu-item">
                        <img src="<?php echo htmlspecialchars($service['ImageURL']); ?>" alt="<?php echo htmlspecialchars($service['ServiceName']); ?>">
                        <h3><?php echo htmlspecialchars($service['ServiceName']); ?></h3>
                        <p><?php echo htmlspecialchars($service['Description']); ?></p>
                        <p class="price">Ksh <?php echo number_format($service['Price'], 2); ?> per day</p>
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
        <script src="script045.js"></script>
    </main>
</body>
</html>