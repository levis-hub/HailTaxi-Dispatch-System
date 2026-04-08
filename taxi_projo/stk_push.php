<?php
session_start();
require_once 'db.php';
require_once 'mpesa_config.php';

// 1. Capture variables from the Form (process_payment.php)
$trip_id = $_GET['trip_id'];
$rating  = isset($_GET['rating']) ? $_GET['rating'] : 5; 
$phone_input = isset($_GET['phone']) ? $_GET['phone'] : '';

// 2. Format Phone for M-Pesa (Safaricom needs 254...)
$phone = "254" . substr(preg_replace('/[^0-9]/', '', $phone_input), -9); 
$amount = 1; // Testing amount

// --- 3. FORCE DATABASE UPDATE (THE RESET) ---
// We mark the trip 'Completed' and save the rating immediately.
// This ensures that when you go home, the "Book Ride" button is fresh.
$update_sql = "UPDATE trips SET trip_status = 'Completed', rating = '$rating' WHERE trip_id = '$trip_id'";
$conn->query($update_sql);

// --- 4. CLEAR THE TRIP SESSION ---
// This kills the 'memory' of the old trip in your browser.
unset($_SESSION['active_trip_id']);
unset($_SESSION['current_trip']); 

// --- 5. TRIGGER M-PESA STK PUSH ---
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
$curl = curl_init($url);
$credentials = base64_encode(CONSUMER_KEY . ':' . CONSUMER_SECRET);
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $credentials));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$curl_response = curl_exec($curl);
$token = json_decode($curl_response)->access_token;

$timestamp = date('YmdHis');
$password = base64_encode(BUSINESS_SHORTCODE . PASSKEY . $timestamp);

$stk_url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$curl_post_data = array(
    'BusinessShortCode' => BUSINESS_SHORTCODE,
    'Password'          => $password,
    'Timestamp'         => $timestamp,
    'TransactionType'   => 'CustomerPayBillOnline',
    'Amount'            => $amount,
    'PartyA'            => $phone,
    'PartyB'            => BUSINESS_SHORTCODE,
    'PhoneNumber'       => $phone,
    'CallBackURL'       => 'https://webhook.site/test', 
    'AccountReference'  => 'HT' . $trip_id,
    'TransactionDesc'   => 'Taxi Fare Payment'
);

$curl = curl_init($stk_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json','Authorization:Bearer '.$token));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
curl_exec($curl); // Trigger the phone buzz

// --- 6. REDIRECT BACK TO UI FOR THE SPINNER ---
// This tells process_payment.php to show the "Verifying" state
header("Location: process_payment.php?trip_id=$trip_id&status=verifying");
exit();
?>