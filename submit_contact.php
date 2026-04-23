<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_username = 'root';      // XAMPP default
$db_password = '';          // XAMPP default (empty)
$db_name = 'registration';

// Email configuration - UPDATED AS REQUESTED
$site_name = "Grand Vista Hotel";  // Changed to Grand Vista Hotel
$admin_email = "bravo@gmail.com";  // Changed to bravo@gmail.com
$email_subject = "Thank You for Contacting Grand Vista Hotel"; // Updated subject

// Initialize variables
$errors = [];
$input = [];

// Only process if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $input['username'] = trim(htmlspecialchars($_POST['username'] ?? ''));
    $input['email'] = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $input['message'] = trim(htmlspecialchars($_POST['message'] ?? ''));

    // Store form data in session for repopulation
    $_SESSION['form_data'] = $input;

    // Validate inputs
    if (empty($input['username'])) {
        $errors['username'] = 'Name is required';
    } elseif (strlen($input['username']) > 50) {
        $errors['username'] = 'Name must be less than 50 characters';
    }

    if (empty($input['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    } elseif (strlen($input['email']) > 100) {
        $errors['email'] = 'Email must be less than 100 characters';
    }

    if (empty($input['message'])) {
        $errors['message'] = 'Message is required';
    }

    // If no validation errors, proceed with database insertion
    if (empty($errors)) {
        try {
            // Create database connection
            $conn = new mysqli($db_host, $db_username, $db_password, $db_name);

            // Check connection
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }

            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO contact_submissions (username, email, message) VALUES (?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("sss", $input['username'], $input['email'], $input['message']);

            // Execute the statement
            if ($stmt->execute()) {
                // Send confirmation email
                $to = $input['email'];
                $subject = $email_subject;
                $message = "
                <html>
                <head>
                    <title>$email_subject</title>
                    <style>
                        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background-color: #f5f5f5; padding: 30px; text-align: center; border-bottom: 3px solid #c9a66b; }
                        h2 { color: #2a5885; }
                        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; font-size: 0.9em; color: #777; }
                        .hotel-signature { font-style: italic; color: #c9a66b; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>Grand Vista Hotel</h2>
                            <p>Luxury Accommodations & Exceptional Service</p>
                        </div>
                        <p>Dear {$input['username']},</p>
                        <p>Thank you for contacting Grand Vista Hotel. We have received your message and our team will respond to you shortly.</p>
                        
                        <p><strong>Your Message:</strong></p>
                        <div style='background: #f9f9f9; padding: 15px; border-left: 3px solid #c9a66b; margin: 15px 0;'>
                            {$input['message']}
                        </div>
                        
                        <p>We typically respond to all inquiries within 24 hours. For urgent matters, please call our front desk at +1 (555) 123-4567.</p>
                        
                        <p class='hotel-signature'>Warm regards,<br>The Grand Vista Hotel Team</p>
                        
                        <div class='footer'>
                            <p>Grand Vista Hotel<br>123 Luxury Avenue, Hospitality District<br>Phone: +1 (555) 123-4567</p>
                            <p>This is an automated message. Please do not reply directly to this email.</p>
                            <p>&copy; " . date('Y') . " Grand Vista Hotel. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
                ";

                // Email headers
                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: Grand Vista Hotel <$admin_email>\r\n";
                $headers .= "Reply-To: $admin_email\r\n";
                $headers .= "X-Mailer: PHP/" . phpversion();

                // Attempt to send email
                @mail($to, $subject, $message, $headers);

                // Set success flag and clear form data
                $_SESSION['form_submitted'] = true;
                unset($_SESSION['form_data']);
                
                // Redirect to prevent form resubmission
                header('Location: index123.php?status=success');
                exit();
            } else {
                throw new Exception("Execute failed: " . $stmt->error);
            }
        } catch (Exception $e) {
            $errors['database'] = "An error occurred. Please try again later.";
            error_log($e->getMessage());
        } finally {
            // Close connections if they exist
            if (isset($stmt)) $stmt->close();
            if (isset($conn)) $conn->close();
        }
    }

    // If we got here, there were validation or database errors
    $_SESSION['errors'] = $errors;
    header('Location: index123.php');
    exit();
} else {
    // If someone tries to access this page directly
    header('Location: index123.php');
    exit();
}
?>