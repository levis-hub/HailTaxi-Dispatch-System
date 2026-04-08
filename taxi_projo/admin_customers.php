<?php
session_start();
require_once 'db.php'; // Database connection

// Security Check: Only Admins allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

// Fetch only Customers from the users table
$sql = "SELECT user_id, fullname, phone_number, email FROM users WHERE user_role = 'Customer'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Directory | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_drivers.css">
</head>
<body>

    <button class="menu-trigger" onclick="location.href='admin_dashboard.php'">⬅ BACK TO HQ</button>

    <div class="container">
        <header class="page-header">
            <h1>Customer Directory</h1>
            <p>Managing the passengers of Hail Taxi</p>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Full Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>#" . $row['user_id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td><span class='badge' style='background: #2ecc71;'>Active</span></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No customers registered yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>