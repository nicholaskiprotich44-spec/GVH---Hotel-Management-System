<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        button {
            flex: 1;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .card {
            background: #fff;
            width: 320px;
            max-width: 100%;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            text-align: left;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .modal-content h3 {
            margin: 0;
            font-size: 18px;
            color: #555;
        }
    </style>
    <script>
        function showWaitingPopup() {
            const modal = document.getElementById("waitingModal");
            modal.style.display = "flex";
        }

        function hideWaitingPopup() {
            const modal = document.getElementById("waitingModal");
            modal.style.display = "none";
        }

        function initiatePayment() {
            let countryCode = document.getElementById("countryCode").value;
            let phone = document.getElementById("phone").value;
            let amount = document.getElementById("amount").value;

            // Validate phone number
            if (phone.length !== 9 || isNaN(phone)) {
                alert("Please enter a valid 9-digit phone number.");
                return;
            }

            let fullPhoneNumber = countryCode + phone; // Combine country code and phone number

            // Show waiting popup
            showWaitingPopup();

            // Send data to backend (stkpush.php)
            fetch("stkpush.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `phone=${fullPhoneNumber}&amount=${amount}`
            })
            .then(response => response.text())
            .then(data => {
                hideWaitingPopup(); // Hide popup when the response is received
                console.log(data);  // Log response (if needed for debugging)
            })
            .catch(error => {
                hideWaitingPopup(); // Hide popup in case of an error
                console.error("Error:", error);
            });
        }

        function redirectToOrderSummary() {
            window.location.href = "order-summary.php";
        }
    </script>
</head>
<body>
    <div class="card">
        <h2>Hotel Payment</h2>
        
        <label>Phone Number:</label>
        <select id="countryCode">
            <option value="254">+254 (Kenya)</option>
            <option value="255">+255 (Tanzania)</option>
            <option value="256">+256 (Uganda)</option>
        </select>
        
        <input type="text" id="phone" placeholder="712345678" maxlength="9">
        
        <label>Amount (KES):</label>
        <input type="number" id="amount" placeholder="Enter amount">

        <div class="button-group">
            <button onclick="initiatePayment()">Pay Now</button>
            <button onclick="redirectToOrderSummary()">Go Back</button>
        </div>
    </div>

    <!-- Modal Popup -->
    <div class="modal" id="waitingModal">
        <div class="modal-content">
            <h3>Processing your payment, please wait...</h3>
        </div>
    </div>
</body>
</html>
