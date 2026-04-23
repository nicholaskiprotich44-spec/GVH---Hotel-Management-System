<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone']; // Get phone number from frontend
    $amount = $_POST['amount']; // Get amount from frontend

    if (empty($phone) || empty($amount)) {
        die("Phone number and amount are required.");
    }

    // API Credentials
    $consumerKey = "UPKy7xIPkmFk1RDeSjNAB0CgNosnYN4CZ05CXWNEEAL4HzPu"; 
    $consumerSecret = "Q0qQTCTr7q4BaYl5hCNm5MFoIVyU9AQvALz9qz1G9CQWxQ2Tb3wU6WPJmGVWoLBO"; 

    // Access Token Request
    $authUrl = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";
    $credentials = base64_encode("$consumerKey:$consumerSecret");

    $ch = curl_init($authUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = json_decode(curl_exec($ch));
    curl_close($ch);

    $accessToken = $result->access_token;
    if (!$accessToken) {
        die("Error: Failed to generate access token.");
    }

    // STK Push API Endpoint
    $stkPushUrl = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

    // STK Push Details
    $BusinessShortCode = "174379";  // Use 174379 for Daraja Sandbox
    $LipaNaMpesaPasskey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
    $Timestamp = date("YmdHis");
    $Password = base64_encode($BusinessShortCode . $LipaNaMpesaPasskey . $Timestamp);
    $TransactionDesc = "Hotel Booking";
    $CallBackURL = "https://yourdomain.com/callback.php";  // Replace with your real callback URL

    // Request Payload
    $stkPushData = [
        "BusinessShortCode" => $BusinessShortCode,
        "Password" => $Password,
        "Timestamp" => $Timestamp,
        "TransactionType" => "CustomerPayBillOnline",
        "Amount" => $amount,
        "PartyA" => $phone,  // Customer's phone number from frontend
        "PartyB" => $BusinessShortCode,
        "PhoneNumber" => $phone,  // Customer's phone number from frontend
        "CallBackURL" => $CallBackURL,
        "AccountReference" => "Grand Hotel",
        "TransactionDesc" => $TransactionDesc
    ];

    $ch = curl_init($stkPushUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($stkPushData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Show Response
    echo "Response: " . $response;
} else {
    echo "Invalid request.";
}
?>
