<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT username, email, phone FROM users WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 10px;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }
        body {
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding-top: 130px; /* Adjusted for spacing */

            background-image: url('images/triangles (3).png');
             background-size: cover;
             background-repeat: no-repeat;
        }
        .container {
            width: 90%;
            max-width: 500px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }
        .sticky-card {
            position: fixed;
            top: 0;
            width: 100%;
            max-width: 480px;
            background: #007bff;
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 10px 10px 10px 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000; /* Keeps it above other content */
        }
        .sticky-card h2 {
            margin-bottom: 10px;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .btn {
            background-color: white;
            color: #007bff;
            border: 2px solid #fff;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            flex: 1;
            text-align: center;
        }
        .btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        .btn-logout {
            border-color: #dc3545;
            color: #dc3545;
        }
        .btn-logout:hover {
            background-color: rgba(220, 53, 69, 0.2);
            color: white;
        }
        .info-group {
            margin-bottom: 10px;
        }
        .info-group strong {
            display: block;
            font-size: 14px;
            color: gray;
        }
        .info-group p {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <!-- Sticky Welcome Card -->
    <div class="sticky-card">
        <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?> 🎉</h2>
        <div class="btn-group">
            <a href="index123.php" class="btn">🔙 Back</a>
            <a href="logout.php" class="btn btn-logout">🚪 Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- User Information Card -->
        <div class="card">
            <h3 class="section-title">👤 Personal Details</h3>
            <div class="info-group">
                <strong>Username</strong>
                <p><?php echo htmlspecialchars($user['username']); ?></p>
            </div>
            <div class="info-group">
                <strong>Email</strong>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <div class="info-group">
                <strong>Phone</strong>
                <p><?php echo htmlspecialchars($user['phone']); ?></p>
            </div>
        </div>

        <!-- Booking History Card -->
        <div class="card">
            <h3 class="section-title">📅 Booking History</h3>
            <p>No bookings yet.</p>
            <!-- You can fetch and display booking details here from the database -->
        </div>

        <!-- Account Settings Card -->
        <div class="card">
            <h3 class="section-title">⚙️ Account Settings</h3>
            <div class="btn-group">
                <a href="update_profile.php" class="btn">✏️ Update Profile</a>
                <a href="change_password.php" class="btn">🔑 Change Password</a>
            </div>
        </div>
    </div>

</body>
</html>
