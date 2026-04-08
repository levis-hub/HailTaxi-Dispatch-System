<?php
session_start();
require_once 'db.php';

// Security: Admins Only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

// THE TRIPLE JOIN: Pulling names from the users table twice using ALIASES (c and d)
$sql = "SELECT t.trip_id, t.pickup_point, t.destination, t.fare_amount, t.trip_status, t.trip_date,
               cust.fullname AS customer_name, 
               priv.fullname AS driver_name
        FROM trips t
        JOIN users cust ON t.customer_id = cust.user_id
        JOIN users priv ON t.driver_id = priv.user_id
        ORDER BY t.trip_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip History | Dispatcher HQ</title>
    <link rel="stylesheet" href="admin_drivers.css"> </head>
<body>
    <button class="menu-trigger" onclick="location.href='admin_dashboard.php'">⬅ BACK TO HQ</button>

    <div class="container">
        <header class="page-header">
            <h1>TRIP RECORDS</h1>
            <p>Full history of fleet movements and transactions</p>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Trip ID</th>
                        <th>Customer</th>
                        <th>Driver</th>
                        <th>Route (From - To)</th>
                        <th>Fare (KES)</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $statusClass = strtolower($row['trip_status']);
                            echo "<tr>";
                            echo "<td>#" . $row['trip_id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['driver_name']) . "</td>";
                            echo "<td><strong>" . $row['pickup_point'] . "</strong> to <strong>" . $row['destination'] . "</strong></td>";
                            echo "<td style='color: #f1c40f; font-weight: bold;'>KES " . number_format($row['fare_amount'], 2) . "</td>";
                            echo "<td><span class='badge $statusClass'>" . $row['trip_status'] . "</span></td>";
                            echo "<td>" . date('M d, Y | H:i', strtotime($row['trip_date'])) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>No trips recorded yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>