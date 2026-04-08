<?php
session_start();
require_once 'db.php';

$trip_id = $_GET['trip_id'];
$sql = "SELECT pickup_coords FROM trips WHERE trip_id = '$trip_id'";
$res = $conn->query($sql);
echo json_encode($res->fetch_assoc());
?>