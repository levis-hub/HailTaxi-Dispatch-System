<?php
require_once 'db.php';
$driver_id = $_GET['driver_id'];

// Extract Lat/Lng from the POINT data in the drivers table
$sql = "SELECT ST_X(location) as lat, ST_Y(location) as lng FROM drivers WHERE driver_id = '$driver_id'";
$res = $conn->query($sql);
echo json_encode($res->fetch_assoc());
?>