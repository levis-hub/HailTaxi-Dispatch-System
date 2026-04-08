<?php
session_start();
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

$customer_id = $_SESSION['user_id'];

// Look for the most recent active or pending trip for this customer
$query = "SELECT t.trip_id, t.trip_status, u.fullname as driver_name, u.phone_number as driver_phone 
          FROM trips t 
          LEFT JOIN users u ON t.driver_id = u.user_id 
          WHERE t.customer_id = '$customer_id' 
          AND t.trip_status IN ('Pending', 'In-Progress', 'Completed') 
          ORDER BY t.trip_id DESC LIMIT 1";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $trip = $result->fetch_assoc();
    // Return the data as JSON so the JavaScript can read it
    echo json_encode($trip);
} else {
    echo json_encode(['trip_status' => 'None']);
}
?>