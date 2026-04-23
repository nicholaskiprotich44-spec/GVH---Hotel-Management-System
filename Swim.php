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

// Fetch all swimming pools from the database
$stmt = $conn->query("SELECT * FROM swimming_pools");
$pools = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Pool</title>
    <link rel="stylesheet" href="styles500.css">
</head>
<body>
    <header>
        <h1>Swimming Pools</h1>
        <p>Come with your family and friends and enjoy facilities our hotel offers.</p>
    </header>

    <!-- Swimming Pools Section -->
    <main>
        <div class="menu-items">
            <?php if (empty($pools)): ?>
                <p>No swimming pools available.</p>
            <?php else: ?>
                <?php foreach ($pools as $pool): ?>
                    <div class="menu-item">
                        <img src="<?php echo htmlspecialchars($pool['ImageURL']); ?>" alt="<?php echo htmlspecialchars($pool['PoolName']); ?>">
                        <h3><?php echo htmlspecialchars($pool['PoolName']); ?></h3>
                        <p><?php echo htmlspecialchars($pool['Description']); ?></p>
                        <p class="price">Ksh <?php echo number_format($pool['Price'], 2); ?> per day</p>
                        <button onclick="addToCart('<?php echo htmlspecialchars($pool['PoolName']); ?>', <?php echo $pool['Price']; ?>)">Add to Cart</button>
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