<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index123.php"); // Redirect if already logged in
    exit();
}

// Initialize variables for form persistence
$username = '';
$error = '';

// Check for login errors passed from process_login.php
if (isset($_GET['error'])) {
    $error = match($_GET['error']) {
        'invalid_credentials' => 'Invalid username or password',
        'empty_fields' => 'Please fill in all fields',
        'database_error' => 'System error. Please try again later',
        default => 'Login failed. Please try again',
    };

    // Persist the username if there was an error
    if (isset($_GET['username'])) {
        $username = htmlspecialchars($_GET['username']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles230.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
</head>
<body>
  <div class="container">
    <div class="image-container">
      <h2>Pick up from where you left and Enjoy our services</h2>
    </div>
    <!-- Form Container -->
    <div class="form-container">
      <h2>Login</h2>

      <?php if (!empty($error)): ?>
        <div class="error-message">
          <i class="ri-error-warning-line"></i> <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <form action="process_login.php" method="POST">
        <div class="form-group">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" 
                 value="<?php echo $username; ?>" required>
        </div>
        <div class="form-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Login</button>
      </form>

      <p>Don't have an account? <a href="register.php">Register here</a>.</p>
      <div class="link-buttons">
        <a href="index1.php" class="website-btn">Visit Website</a>
        <a href="admin/login.php" class="btn admin-btn">Login as Admin</a>
      </div>
    </div>
  </div>
</body>
</html>
