<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    echo "<script>alert('Please log in to place an order.'); window.location.href='login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link rel="stylesheet" href="orders.css" class="rel">
    <style>
        .btns {
    text-align: center;
    margin: 20px 0;
}

.btns button {
    background: #4CAF50;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s ease;
}

.btns button:hover {
    background: #45a049;
}
    </style>
</head>
<body>
    <div class="order-summary">
        <h2>Order Summary</h2>
        <div id="order-items"></div>
        <p class="order-total">Total: Ksh <span id="order-total">0.00</span></p>
        <div class="buttons">
            <a href="index123.php" class="href"><button onclick="goBack()">Back</button></a>
            <button onclick="confirmOrder()">Confirm Order</button> <!-- Updated button name -->
        </div>
        <div id="confirmPaymentBtnContainer" style="display: none;">
            <!-- This button will appear after successful order confirmation -->
            <button id="confirmPaymentBtn" onclick="showPaymentOptions()">Confirm Payment</button>
        </div>
        <div class="btns">
            <button onclick="confirmPayment()">Confirm Payment</button>
        </div>
    </div>
    
    <!-- Payment Method Popup -->
    <div class="overlay" id="overlay" style="display: none;"></div>
    <div class="payment-popup" id="paymentPopup" style="display: none;">
        <h3>Choose Payment Method</h3>
        <form action="pay.php" method="post" style="display: inline;">
            <button type="submit" name="paymentMethod" value="M-Pesa">M-Pesa</button>
        </form>
        <button onclick="selectPayment('Credit Card')">Credit Card</button>
        <button onclick="selectPayment('PayPal')">PayPal</button>
        <button onclick="closePaymentPopup()">Cancel</button>
    </div>

<script src="orders.js"></script>

<script>
    // Function to handle order confirmation
    function confirmOrder() {
        const cart = JSON.parse(localStorage.getItem("cart")) || [];
        const total = localStorage.getItem("total") || "0.00";
        const email = <?php echo json_encode($_SESSION['user_email']); ?>; // Get user email from session

        // Prepare the order data
        const orderData = {
            items: cart,
            total: total,
            email: email
        };

        console.log("Sending order data:", orderData);  // Log the data to console

        // AJAX request to process the order and save it in the database
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "process_order.php", true);
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // Process the response
                const response = JSON.parse(xhr.responseText);
                console.log("Server response:", response);  // Log the server response

                if (response.success) {
                    alert('Order placed successfully!');

                    // Ensure the payment confirmation button is displayed after successful order
                    document.getElementById('confirmPaymentBtnContainer').style.display = 'block';
                } else {
                    alert('Error placing order: ' + response.message);
                }
            }
        };
        xhr.send(JSON.stringify(orderData));  // Send the order data to the server
    }

    // Function to show payment options
    function showPaymentOptions() {
        // Display the payment popup when Confirm Payment button is clicked
        document.getElementById('paymentPopup').style.display = 'block';
        document.getElementById('overlay').style.display = 'block';
    }

    // Function to close the payment popup
    function closePaymentPopup() {
        document.getElementById("paymentPopup").style.display = "none";
        document.getElementById("overlay").style.display = "none";
    }

    // Function to handle the selection of a payment method
    function selectPayment(method) {
        alert('Selected payment method: ' + method);
        // You can replace this with your actual logic to redirect to the payment page
        window.location.href = "pay.php?method=" + method;
    }
</script>

</body>
</html>
