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

// Fetch all food items
$foodStmt = $conn->query("SELECT * FROM menu_items WHERE Category = 'Food'");
$foodItems = $foodStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all drink items
$drinkStmt = $conn->query("SELECT * FROM menu_items WHERE Category = 'Drink'");
$drinkItems = $drinkStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food & Drinks Order</title>
  <link rel="stylesheet" href="styles600.css">
</head>
<body>
  <header>
    <h1>Food & Drinks</h1>
  </header>

  <main>
    <!-- Section for Food -->
    <section class="menu-section">
      <h2>Food</h2>
      <div class="menu-items">
        <?php if (empty($foodItems)): ?>
          <p>No food items available.</p>
        <?php else: ?>
          <?php foreach ($foodItems as $item): ?>
            <div class="card">
              <img src="<?php echo htmlspecialchars($item['ImageURL']); ?>" alt="<?php echo htmlspecialchars($item['ItemName']); ?>">
              <h3><?php echo htmlspecialchars($item['ItemName']); ?></h3>
              <p><?php echo htmlspecialchars($item['Description']); ?></p>
              <p class="price">Ksh <?php echo number_format($item['Price'], 2); ?></p>
              <button onclick="addToCart('<?php echo htmlspecialchars($item['ItemName']); ?>', <?php echo $item['Price']; ?>)">Add to Cart</button>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Section for Drinks -->
    <section class="menu-section">
      <h2>Drinks</h2>
      <div class="menu-items">
        <?php if (empty($drinkItems)): ?>
          <p>No drink items available.</p>
        <?php else: ?>
          <?php foreach ($drinkItems as $item): ?>
            <div class="card">
              <img src="<?php echo htmlspecialchars($item['ImageURL']); ?>" alt="<?php echo htmlspecialchars($item['ItemName']); ?>">
              <h3><?php echo htmlspecialchars($item['ItemName']); ?></h3>
              <p><?php echo htmlspecialchars($item['Description']); ?></p>
              <p class="price">Ksh <?php echo number_format($item['Price'], 2); ?></p>
              <button onclick="addToCart('<?php echo htmlspecialchars($item['ItemName']); ?>', <?php echo $item['Price']; ?>)">Add to Cart</button>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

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