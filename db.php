<?php
// Database configuration
$servername = "localhost";  // Replace with your database server if different (e.g., localhost)
$username = "root";         // Replace with your database username
$password = "";             // Replace with your database password
$dbname = "registration";   // Replace with your database name

// Create connection using a more secure and modern approach (mysqli with error handling)
try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Set the character set for the connection to UTF-8 to ensure proper character encoding
    $conn->set_charset("utf8");

} catch (Exception $e) {
    // Handle connection error gracefully
    error_log("Database connection error: " . $e->getMessage());
    // You can display a custom message or redirect the user to an error page
    die("Unable to connect to the database. Please try again later.");
}

// Ensure the database connection is closed when the script ends
register_shutdown_function(function() use ($conn) {
    if ($conn instanceof mysqli) {
        $conn->close();
    }
});
?>
