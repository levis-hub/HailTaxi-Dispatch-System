<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Customer') {
    die("Access Denied.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_SESSION['user_id'];
    
    // 1. ACTIVE TRIP GUARD: If they have a trip, send them straight to the status page
    $check_active = "SELECT trip_id FROM trips WHERE customer_id = '$customer_id' AND trip_status IN ('Pending', 'In-Progress')";
    $active_res = $conn->query($check_active);
    
    if ($active_res->num_rows > 0) {
        // Redirect back so they see the "Trip in Progress" card instead of booking again
        header("Location: book_ride.php");
        exit();
    }

    $pickup_name = mysqli_real_escape_string($conn, $_POST['pickup']);
    $dest_name = mysqli_real_escape_string($conn, $_POST['destination']);
    $pickup_coords = mysqli_real_escape_string($conn, $_POST['pickup_coords']); 
    $fare = mysqli_real_escape_string($conn, $_POST['fare_amount']);

    // Parse Customer Coordinates
    $coords_arr = explode(',', $pickup_coords);
    $p_lat = (float)$coords_arr[0];
    $p_lng = (float)$coords_arr[1];

    // 2. SMART PROXIMITY DISPATCH (Pulling from 'drivers' table as seen in your screenshot)
    // We get the Latitude/Longitude from the POINT data and the license plate
    $drivers_sql = "SELECT d.driver_id, u.fullname, d.license_number, 
                    ST_X(d.current_location) as d_lat, ST_Y(d.current_location) as d_lng
                    FROM users u
                    JOIN drivers d ON u.user_id = d.driver_id
                    WHERE u.status = 'Active' 
                    AND d.driver_id NOT IN (SELECT driver_id FROM trips WHERE trip_status = 'In-Progress')";
    
    $driver_res = $conn->query($drivers_sql);
    $best_driver_id = null;
    $shortest_distance = 999999; 

    if ($driver_res && $driver_res->num_rows > 0) {
        while($driver = $driver_res->fetch_assoc()) {
            $d_lat = (float)$driver['d_lat'];
            $d_lng = (float)$driver['d_lng'];

            // Haversine Formula
            $earth_radius = 6371; 
            $dLat = deg2rad($d_lat - $p_lat);
            $dLon = deg2rad($d_lng - $p_lng);
            
            $a = sin($dLat/2) * sin($dLat/2) +
                 cos(deg2rad($p_lat)) * cos(deg2rad($d_lat)) * sin($dLon/2) * sin($dLon/2);
            $c = 2 * atan2(sqrt($a), sqrt(1-$a));
            $distance = $earth_radius * $c;

            if ($distance < $shortest_distance) {
                $shortest_distance = $distance;
                $best_driver_id = $driver['driver_id'];
            }
        }

        // 3. Assignment (15km radius)
        if ($best_driver_id && $shortest_distance <= 15) {
            $sql = "INSERT INTO trips (customer_id, driver_id, pickup_point, destination, pickup_coords, fare_amount, trip_status) 
                    VALUES ('$customer_id', '$best_driver_id', '$pickup_name', '$dest_name', '$pickup_coords', '$fare', 'Pending')";

            if ($conn->query($sql) === TRUE) {
                header("Location: book_ride.php?booking=success");
                exit();
            } else {
                echo "Database Error: " . $conn->error;
            }
        } else {
            echo "<script>alert('No drivers found within 15km.'); window.location.href='book_ride.php';</script>";
        }
    } else {
        echo "<script>alert('All drivers are currently busy or offline.'); window.location.href='book_ride.php';</script>";
    }
}
$conn->close();
?>