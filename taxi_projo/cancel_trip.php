<?php
session_start();
require_once 'db.php';

if (isset($_GET['trip_id']) && isset($_SESSION['user_id'])) {
    $trip_id = $_GET['trip_id'];
    $customer_id = $_SESSION['user_id'];

    // Update the trip status to 'Cancelled'
    $sql = "UPDATE trips SET trip_status = 'Cancelled' WHERE trip_id = '$trip_id' AND customer_id = '$customer_id'";
    
    if ($conn->query($sql)) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid Request";
}
$conn->close();
?>