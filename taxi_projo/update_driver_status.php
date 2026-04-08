<?php
session_start();
require_once 'db.php';

if (isset($_GET['status']) && isset($_SESSION['user_id'])) {
    $driver_id = $_SESSION['user_id'];
    $new_status = $conn->real_escape_string($_GET['status']);

    $sql = "UPDATE drivers SET current_status = '$new_status' WHERE driver_id = '$driver_id'";
    
    if ($conn->query($sql)) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid Request";
}
?>