<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Driver') {
    header("Location: login.html");
    exit();
}

$driver_id = $_SESSION['user_id'];

// --- Enhanced SQL to get Customer Names from the users table ---
$sql = "SELECT t.*, u.fullname as customer_name 
        FROM trips t 
        LEFT JOIN users u ON t.customer_id = u.user_id 
        WHERE t.driver_id = '$driver_id' 
        ORDER BY t.trip_id DESC";

$trips = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip History | Hail Taxi Driver</title>
    <link rel="stylesheet" href="driver_style.css"> <link rel="stylesheet" href="drive_history.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dark-theme">

    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo" onclick="location.href='driver_home.php'" style="cursor:pointer">HAIL<span>TAXI</span></div>
            </div>
            <nav class="side-menu">
                <a href="driver_dashboard.php"><i class="fas fa-home"></i> Home</a>
                <a href="driver_trips.php" class="active"><i class="fas fa-history"></i> Trip History</a>
                <a href="driver_earnings.php"><i class="fas fa-wallet"></i> Earnings</a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1><i class="fas fa-route"></i> Ride History</h1>
                <p>Track your previous journeys and customer feedback.</p>
            </header>

            <section class="history-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th><i class="far fa-calendar-alt"></i> Date</th>
                                <th><i class="fas fa-user"></i> Customer</th>
                                <th><i class="fas fa-map-marker-alt"></i> Pickup</th>
                                <th><i class="fas fa-flag-checkered"></i> Destination</th>
                                <th><i class="fas fa-money-bill-wave"></i> Fare</th>
                                <th><i class="fas fa-info-circle"></i> Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($trips->num_rows > 0): ?>
                                <?php while($row = $trips->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($row['trip_date'])); ?></td>
                                    <td><b><?php echo htmlspecialchars($row['customer_name'] ?? 'Guest'); ?></b></td>
                                    <td class="addr"><?php echo htmlspecialchars($row['pickup_point']); ?></td>
                                    <td class="addr"><?php echo htmlspecialchars($row['destination']); ?></td>
                                    <td class="fare">KES <?php echo number_format($row['fare_amount'], 2); ?></td>
                                    <td>
                                        <span class="status-pill <?php echo strtolower($row['trip_status']); ?>">
                                            <?php echo strtoupper($row['trip_status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding: 50px; opacity: 0.5;">No trips found in your history.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>