<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$customer_id = $_SESSION['user_id'];

// 1. Define the query
$sql = "SELECT t.*, u.fullname as driver_name, d.plate_number 
        FROM trips t 
        LEFT JOIN users u ON t.driver_id = u.user_id 
        LEFT JOIN drivers d ON t.driver_id = d.driver_id
        WHERE t.customer_id = '$customer_id' 
        -- We show everything that has been assigned a driver for the demo
        AND t.driver_id IS NOT NULL 
        ORDER BY t.trip_id DESC";

$result = $conn->query($sql);

// 3. Safety Check: If the query failed, make $result an empty object so the page doesn't crash
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Rides | Hail Taxi</title>
    <link rel="stylesheet" href="customer_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .history-container { padding: 40px; max-width: 900px; margin: auto; }
        .trip-log-card {
            background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 20px;
            display: grid; grid-template-columns: 1fr 2fr 1fr; align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid #f1c40f;
            color: #333;
        }
    </style>
</head>
<body class="light-theme">
    <nav class="navbar">
        <div class="logo" onclick="location.href='customer_home.php'" style="cursor:pointer">HAIL<span>TAXI</span></div>
        <button onclick="location.href='customer_home.php'" class="theme-btn">Back</button>
    </nav>

    <div class="history-container">
        <h2>Your Ride History</h2>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="trip-log-card">
                    <div><?php echo date('M d, Y', strtotime($row['completed_at'])); ?></div>
                    <div>
                        <h4>To: <?php echo $row['destination']; ?></h4>
                        <p>Driver: <?php echo $row['driver_name']; ?> (<?php echo $row['plate_number']; ?>)</p>
                        <div style="color: #f1c40f;">
                            <?php echo str_repeat('★', $row['rating']); ?>
                        </div>
                    </div>
                    <div style="font-weight:bold; color:#27ae60;">KES <?php echo $row['fare_amount']; ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No past trips found. Once you pay for a ride, it will appear here!</p>
        <?php endif; ?>
    </div>
</body>
</html>