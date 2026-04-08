<?php
session_start();
require_once 'db.php';
require_once 'mail_config.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

// --- 1. HANDLE APPROVE/REJECT ACTIONS ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $driver_id = $conn->real_escape_string($_GET['id']);
    $action = $_GET['action'];

    // Fetch driver details (Email & Name) BEFORE updating
    $user_query = "SELECT fullname, email FROM users WHERE user_id = '$driver_id'";
    $user_res = $conn->query($user_query);
    
    if ($user_res && $user_res->num_rows > 0) {
        $user_data = $user_res->fetch_assoc();
        $email = $user_data['email'];
        $name = $user_data['fullname'];

        if ($action == 'approve') {
            $update_sql = "UPDATE users SET status = 'Active' WHERE user_id = '$driver_id'";
            $subject = "Welcome to the Fleet, $name! 🚖";
            $body = "
                <h3 style='color: #00ff9d;'>Congratulations!</h3>
                <p>Your driver application for <b>Hail Taxi</b> has been officially approved.</p>
                <p>You can now log in to your dashboard and start accepting ride requests.</p>
                <div style='margin-top: 20px;'>
                    <a href='http://localhost/taxi_projo/login.html' style='background:#ffcc00; color:#000; padding:12px 25px; text-decoration:none; border-radius:30px; font-weight:bold; display:inline-block;'>START DRIVING NOW</a>
                </div>";
            $msg = "Driver Approved & Notified!";
        } elseif ($action == 'reject') {
            $update_sql = "UPDATE users SET status = 'Rejected' WHERE user_id = '$driver_id'";
            $subject = "Update regarding your Driver Application";
            $body = "
                <h3 style='color: #ff4d4d;'>Hello $name,</h3>
                <p>Thank you for your interest in joining Hail Taxi.</p>
                <p>After reviewing your documents, we regret to inform you that we cannot proceed with your application at this time.</p>
                <p>If you believe this is an error, please visit our HQ or contact support for a manual review.</p>";
            $msg = "Driver Rejected & Notification Sent.";
        }

        if (isset($update_sql) && $conn->query($update_sql)) {
            // Attempt to send email but don't let a mail failure stop the DB update
            try {
                sendHailEmail($email, $name, $subject, $body);
            } catch (Exception $e) {
                $msg .= " (Warning: Email notification failed to send)";
            }
            echo "<script>alert('$msg'); window.location='admin_drivers.php';</script>";
            exit();
        }
    }
}

// --- 2. THE STATS ---
$total_sql = "SELECT COUNT(*) as count FROM users WHERE user_role = 'Driver' AND status = 'Active'";
$total_drivers = $conn->query($total_sql)->fetch_assoc()['count'];

// --- 3. THE ACTIVE FLEET ---
$active_sql = "SELECT u.user_id, u.fullname, u.phone_number, d.license_number, d.plate_number 
               FROM users u
               INNER JOIN drivers d ON u.user_id = d.driver_id
               WHERE u.user_role = 'Driver' AND u.status = 'Active'";
$active_res = $conn->query($active_sql);

// --- 4. THE APPLICANTS ---
$pending_sql = "SELECT u.user_id, u.fullname, u.phone_number, d.national_id, d.license_number 
                 FROM users u
                 INNER JOIN drivers d ON u.user_id = d.driver_id
                 WHERE u.user_role = 'Driver' AND u.status = 'Pending'";
$pending_res = $conn->query($pending_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fleet Management | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_drivers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stats-banner { background: #00162d; color: #f1c40f; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; }
        .stats-banner i { font-size: 2em; margin-right: 15px; }
        .section-title { color: #f1c40f; border-left: 5px solid #f1c40f; padding-left: 10px; margin: 30px 0 15px 0; text-transform: uppercase; }
        .badge.active { background: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8em; }
        
        .search-container { position: relative; margin-bottom: 20px; }
        .search-container i { position: absolute; left: 15px; top: 12px; color: #f1c40f; }
        .search-bar { 
            width: 100%; padding: 12px 12px 12px 45px; border-radius: 25px; 
            border: 1px solid #333; background: #00162d; color: white; outline: none;
            transition: border-color 0.3s;
        }
        .search-bar:focus { border-color: #f1c40f; }
    </style>
</head>
<body>
    <button class="menu-trigger" onclick="location.href='admin_dashboard.php'">⬅ BACK TO HQ</button>

    <div class="container">
        <header class="page-header">
            <h1>FLEET OPERATIONS</h1>
            <p>Manage active drivers and verify new applications</p>
        </header>

        <div class="stats-banner">
            <i class="fas fa-id-card"></i>
            <div>
                <h3 style="margin:0;">TOTAL ACTIVE FLEET</h3>
                <p style="margin:0; font-size: 1.5em; font-weight: bold;"><?php echo $total_drivers; ?> Drivers Verified</p>
            </div>
        </div>

        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" id="driverSearch" class="search-bar" placeholder="Search by name, license, or plate number..." onkeyup="filterDrivers()">
        </div>

        <h2 class="section-title">Verified Active Drivers</h2>
        <div class="table-container">
            <table id="activeTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>License</th>
                        <th>Plate No.</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($active_res && $active_res->num_rows > 0): ?>
                        <?php while($row = $active_res->fetch_assoc()): ?>
                            <tr class="driver-row">
                                <td><b><?php echo htmlspecialchars($row['fullname']); ?></b></td>
                                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['license_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['plate_number']); ?></td>
                                <td><span class="badge active">ACTIVE</span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No active drivers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2 class="section-title">New Applications (Pending)</h2>
        <div class="table-container">
            <table id="pendingTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>National ID</th>
                        <th>License No.</th>
                        <th>Decision</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pending_res && $pending_res->num_rows > 0): ?>
                        <?php while($row = $pending_res->fetch_assoc()): ?>
                            <tr class="driver-row">
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['national_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['license_number']); ?></td>
                                <td>
                                    <a href='admin_drivers.php?action=approve&id=<?php echo $row['user_id']; ?>' class='btn approve'>Approve</a>
                                    <a href='admin_drivers.php?action=reject&id=<?php echo $row['user_id']; ?>' class='btn reject'>Reject</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px;">All caught up! No new applications.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function filterDrivers() {
        let input = document.getElementById('driverSearch');
        let filter = input.value.toLowerCase();
        let tables = [document.getElementById('activeTable'), document.getElementById('pendingTable')];
        
        tables.forEach(table => {
            if(!table) return;
            let rows = table.getElementsByClassName('driver-row');
            for (let i = 0; i < rows.length; i++) {
                let textContent = rows[i].textContent.toLowerCase();
                rows[i].style.display = (textContent.indexOf(filter) > -1) ? "" : "none";
            }
        });
    }
    </script>
</body>
</html>