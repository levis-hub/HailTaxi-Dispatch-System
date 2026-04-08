<?php
session_start();
require_once 'db.php';

if (isset($_GET['trip_id'])) {
    $trip_id = $_GET['trip_id'];
    $driver_id = $_SESSION['user_id'];
    $finish_time = date("Y-m-d H:i:s");

    // 1. Mark trip as Completed
    $sql = "UPDATE trips SET 
            trip_status = 'Arrived', 
            completed_at = '$finish_time' 
            WHERE trip_id = '$trip_id'";

    if ($conn->query($sql)) {
        // 2. Set Driver back to 'Active' (Available for new jobs)
        $conn->query("UPDATE drivers SET status = 'Active' WHERE driver_id = '$driver_id'");
        
        // Redirect to Driver's home/dashboard
        header("Location: driver_dashboard.php");
        exit();
    }
}
?>