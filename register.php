<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: index123.php"); // Redirect if already logged in
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="styles230.css">
</head>
<body>
<div class="container">
    <!-- Image Container -->
    <div class="image-container">
    <h2>Create an account to access exclusive content, discounts, and features</h2>
</div>
    <!-- Form Container -->
    <div class="form-container">

    <h2>Register</h2>
    <form action="process_register.php" method="POST">
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="form-group">
        <label for="confirm-password">Confirm Password:</label>
        <input type="password" id="confirm-password" name="confirm-password" required>
      </div>
      <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a>.</p>
    <a href="index1.php" class="href">Go to website</h3></a>
    
    </div>
  </div>
</body>
</html>

































































<!--

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Page</title>
  <link rel="stylesheet" href="styles230.css">
</head>
<body>
  <div class="container">
    <div class="image-container">
      <h2>Create an account to access exclusive content, discounts, and features</h2>
    </div>

    <div class="form-container">
      <h2>Register</h2>
      <form id="registerForm">
        <div class="input-group">
          <label for="registerName">Name</label>
          <input type="text" id="registerName" required>
        </div>
        <div class="input-group">
          <label for="registerEmail">Email</label>
          <input type="email" id="registerEmail" required>
        </div>
        <div class="input-group">
          <label for="registerPassword">Password</label>
          <input type="password" id="registerPassword" required>
        </div>
        <div class="form-group">
          <label for="confirm-password">Confirm Password:</label>
          <input type="password" id="confirm-password" name="confirm-password" required>
        </div>
        <button type="submit">Register</button>
      </form>
      <p>Already have an account? <a href="login.html">Login here</a>.</p>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>-->