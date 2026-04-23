<?php
// Database connection
$host = 'localhost';
$db = 'registration';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$id = $_POST['id'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : null;

// Update user in database
if ($password) {
  $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
} else {
  $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$id";
}

if ($conn->query($sql) {
  echo "User updated successfully!";
} else {
  echo "Error updating user: " . $conn->error;
}

$conn->close();
?>