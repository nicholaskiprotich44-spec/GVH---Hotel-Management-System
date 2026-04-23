<?php
session_start();
include 'database.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current user details
try {
    $stmt = $conn->prepare("SELECT username, email, phone FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);

    if (empty($new_username) || empty($new_email) || empty($new_phone)) {
        $message = "All fields are required!";
    } else {
        try {
            $update_stmt = $conn->prepare("UPDATE users SET username = :username, email = :email, phone = :phone WHERE id = :id");
            $update_stmt->bindParam(':username', $new_username);
            $update_stmt->bindParam(':email', $new_email);
            $update_stmt->bindParam(':phone', $new_phone);
            $update_stmt->bindParam(':id', $user_id);

            if ($update_stmt->execute()) {
                $_SESSION['username'] = $new_username; // Update session
                $message = "Profile updated successfully!";
            } else {
                $message = "Error updating profile.";
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;

            background-image: url('images/triangles (3).png');
             background-size: cover;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .input-container {
            position: relative;
        }
        .input-container input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            color: green;
            margin-top: 10px;
        }
        .error {
            color: red;
        }
        .back-btn {
            background-color: #6c757d;
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 10px;
            color: white;
        }
        .back-btn:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Update Profile</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-container">
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-container">
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <div class="input-container">
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>
            </div>

            <button type="submit">Update Profile</button>
        </form>

        <p class="<?php echo ($message === 'Profile updated successfully!') ? 'message' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <!-- Back to Profile Button -->
        <a href="profile.php" class="back-btn">Back to Profile</a>
    </div>
</body>
</html>
