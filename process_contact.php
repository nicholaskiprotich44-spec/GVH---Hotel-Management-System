<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection settings
$host = 'localhost'; // or your host
$dbname = 'registration'; // your database name
$username = 'your_db_username'; // your database username
$password = 'your_db_password'; // your database password

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validate inputs (basic validation)
    if (empty($name) || empty($email) || empty($message)) {
        throw new Exception('All fields are required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format.');
    }

    // Prepare SQL statement
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)");
    
    // Bind parameters
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);

    // Execute the statement
    $stmt->execute();

    // Redirect or display success message
    $_SESSION['success_message'] = 'Your message has been sent successfully!';
    header('Location: contact_form_page.php'); // Redirect back to the form page
    exit();

} catch (PDOException $e) {
    // Handle database errors
    $_SESSION['error_message'] = 'Database error: ' . $e->getMessage();
    header('Location: contact_form_page.php');
    exit();
} catch (Exception $e) {
    // Handle other errors
    $_SESSION['error_message'] = $e->getMessage();
    header('Location: contact_form_page.php');
    exit();
}