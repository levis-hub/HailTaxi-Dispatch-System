<?php
session_start();
require_once 'db.php';

$customer_id = $_SESSION['user_id'];
$pickup_lat = $_POST['pickup_lat'];
$pickup_lng = $_POST['pickup_lng'];

// 1. Fetch all ACTIVE and NOT BUSY drivers
$drivers_query = "SELECT user_id, fullname, current_lat, current_lng FROM users 
                  WHERE user_role = 'Driver' AND status = 'Active' 
                  AND user_id NOT IN (SELECT driver_id FROM trips WHERE trip_status = 'In-Progress')";

$result = $conn->query($drivers_query);
$nearest_driver = null;
$min_distance = 999999; // Initialize with a high number

while($driver = $result->fetch_assoc()) {
    // 2. Haversine Formula for Proximity
    $theta = $pickup_lng - $driver['current_lng'];
    $dist = sin(deg2rad($pickup_lat)) * sin(deg2rad($driver['current_lat'])) +  cos(deg2rad($pickup_lat)) * cos(deg2rad($driver['current_lat'])) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $km = $miles * 1.609344;

    if ($km < $min_distance) {
        $min_distance = $km;
        $nearest_driver = $driver;
    }
}

// 3. Assign the trip to the closest driver
if ($nearest_driver && $min_distance < 10) { // Limit to 10km radius
    $driver_id = $nearest_driver['user_id'];
    $sql = "INSERT INTO trips (customer_id, driver_id, trip_status, pickup_coords) 
            VALUES ('$customer_id', '$driver_id', 'Pending', '$pickup_lat,$pickup_lng')";
    $conn->query($sql);
    echo json_encode(["status" => "success", "driver" => $nearest_driver['fullname']]);
} else {
    echo json_encode(["status" => "error", "message" => "No drivers nearby."]);
}
?>