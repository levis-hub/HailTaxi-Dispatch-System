<?php
session_start();
require_once 'db.php';

// Check if the user is a logged-in driver
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Driver') {
    echo json_encode(['new_job' => false]);
    exit();
}

$driver_id = $_SESSION['user_id'];

// Look for a trip assigned to this driver that is still 'Pending'
$sql = "SELECT * FROM trips 
        WHERE driver_id = '$driver_id' 
        AND trip_status = 'Pending' 
        ORDER BY trip_id DESC LIMIT 1";

$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $trip = $res->fetch_assoc();
    // Return the trip details as a JSON object for the JavaScript
    echo json_encode([
        'new_job' => true,
        'trip_id' => $trip['trip_id'],
        'pickup' => $trip['pickup_point'],
        'destination' => $trip['destination'],
        'fare' => $trip['fare_amount']
    ]);
} else {
    echo json_encode(['new_job' => false]);
}

$conn->close();
?>