<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['trip_id'])) {
    die("Unauthorized access.");
}

$trip_id = mysqli_real_escape_string($conn, $_GET['trip_id']);
$driver_id = $_SESSION['user_id'];
$accept_time = date("Y-m-d H:i:s");

// 1. UPDATE TRIP STATUS & AUDIT TRAIL
// We record the driver_id and the exact time of acceptance for the Admin audit
$sql = "UPDATE trips SET 
        trip_status = 'In-Progress', 
        driver_id = '$driver_id',
        accepted_at = '$accept_time' 
        WHERE trip_id = '$trip_id' AND trip_status = 'Pending'";

if ($conn->query($sql) && $conn->affected_rows > 0) {
    // 2. MARK DRIVER AS BUSY (So they don't get other jobs while on this one)
    $conn->query("UPDATE drivers SET status = 'Busy' WHERE driver_id = '$driver_id'");
    
    // Redirect to dashboard with a 'trip_active' flag to trigger the navigation map
    header("Location: driver_dashboard.php?trip_active=true&trip_id=" . $trip_id);
    exit();
} else {
    // If someone else already accepted or it was cancelled
    echo "<script>alert('Trip is no longer available.'); window.location.href='driver_dashboard.php';</script>";
}
?>