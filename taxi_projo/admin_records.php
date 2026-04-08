<?php
session_start();
require_once 'db.php'; // Connect to your database

// Security check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

/** * UPDATED QUERY: 
 * 1. We JOIN the users table twice (once for customer, once for driver).
 * 2. We use 'AS' to rename columns so they match your HTML perfectly.
 */
$sql = "SELECT 
            t.trip_date, 
            t.pickup_point AS pickup_loc, 
            t.destination AS dropoff_loc, 
            t.fare_amount AS fare, 
            u1.fullname AS customer_name, 
            u2.fullname AS driver_name
        FROM trips t
        LEFT JOIN users u1 ON t.customer_id = u1.user_id
        LEFT JOIN users u2 ON t.driver_id = u2.user_id
        ORDER BY t.trip_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Records | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_records.css">
</head>
<body>
    <button class="menu-trigger" onclick="location.href='admin_dashboard.php'">⬅ BACK TO HQ</button>
    
    <div class="container">
        <header class="page-header">
            <h1>Trip Records</h1>
            <p>Full audit log of all system activity</p>
        </header>

        <div class="records-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Driver</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th>Fare (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M, Y H:i', strtotime($row['trip_date'])); ?></td>
                                
                                <td><?php echo htmlspecialchars($row['customer_name'] ?? 'Unknown'); ?></td>
                                <td><?php echo htmlspecialchars($row['driver_name'] ?? 'Not Assigned'); ?></td>
                                
                                <td title="<?php echo htmlspecialchars($row['pickup_loc']); ?>">
                                    <?php echo substr(htmlspecialchars($row['pickup_loc']), 0, 30) . '...'; ?>
                                </td>
                                
                                <td title="<?php echo htmlspecialchars($row['dropoff_loc']); ?>">
                                    <?php echo substr(htmlspecialchars($row['dropoff_loc']), 0, 30) . '...'; ?>
                                </td>
                                
                                <td class="fare">KES <?php echo number_format($row['fare'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">No records found yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>