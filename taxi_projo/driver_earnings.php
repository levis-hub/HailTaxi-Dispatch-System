<?php
session_start();
require_once 'db.php';

$driver_id = $_SESSION['user_id'];

// Calculate total earnings from completed rides
$query = "SELECT SUM(fare_amount) as total FROM trips WHERE driver_id = '$driver_id' AND trip_status = 'Completed'";
$res = $conn->query($query);
$data = $res->fetch_assoc();
$earnings = $data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Earnings | Hail Taxi</title>
    <link rel="stylesheet" href="driver_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dark-theme">
    <div class="earnings-container" style="padding: 50px; text-align: center;">
        <h1 style="color: var(--gold)">Your Wallet</h1>
        <div class="card" style="background: #002244; padding: 40px; border-radius: 15px; display: inline-block;">
            <i class="fas fa-coins" style="font-size: 50px; color: var(--gold);"></i>
            <h2 style="font-size: 40px;">KES <?php echo number_format($earnings, 2); ?></h2>
            <p>Total Revenue from Completed Trips</p>
        </div>
        <br><br>
        <button onclick="window.history.back()" class="theme-btn" style="padding: 10px 20px;">Back to Dashboard</button>
    </div>
</body>
</html>