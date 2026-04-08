<?php
session_start();
require_once 'db.php';

if (isset($_GET['coords'])) {
    $driver_id = $_SESSION['user_id'];
    $coords = mysqli_real_escape_string($conn, $_GET['coords']);
    
    // Log the distress signal for the Admin
    $sql = "INSERT INTO emergency_alerts (driver_id, location_coords, status) 
            VALUES ('$driver_id', '$coords', 'Unresolved')";
            
    if ($conn->query($sql)) {
        echo "Alert Logged";
    }
}
?>