<?php
// M-Pesa API Credentials
$consumerKey = "UPKy7xIPkmFk1RDeSjNAB0CgNosnYN4CZ05CXWNEEAL4HzPu"; // Replace with your actual Consumer Key
$consumerSecret = "Q0qQTCTr7q4BaYl5hCNm5MFoIVyU9AQvALz9qz1G9CQWxQ2Tb3wU6WPJmGVWoLBO"; // Replace with your actual Consumer Secret

// API URL for generating access token
$access_token_url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

// Encode credentials to Base64
$credentials = base64_encode($consumerKey . ":" . $consumerSecret);

// Initialize cURL
$ch = curl_init($access_token_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Authorization: Basic " . $credentials));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);

// Decode response
$result = json_decode($response);

// Check if token was generated
if (isset($result->access_token)) {
    echo "Access Token: " . $result->access_token;
} else {
    echo "Error generating access token: " . $response;
}
?>
