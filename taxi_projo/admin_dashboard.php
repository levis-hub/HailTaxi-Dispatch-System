<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

// --- DATA FETCHING ---
$live_trips_sql = "SELECT t.*, u.fullname as customer FROM trips t JOIN users u ON t.customer_id = u.user_id WHERE t.trip_status IN ('Pending', 'In-Progress') ORDER BY t.trip_id DESC LIMIT 5";
$live_trips_res = $conn->query($live_trips_sql);

$pending_apps_sql = "SELECT u.fullname, d.license_number, u.user_id FROM users u JOIN drivers d ON u.user_id = d.driver_id WHERE u.status = 'Pending' LIMIT 3";
$pending_apps_res = $conn->query($pending_apps_sql);

$active_drivers = $conn->query("SELECT COUNT(*) as count FROM drivers WHERE current_status = 'Available'")->fetch_assoc()['count'];
$ongoing_trips = $conn->query("SELECT COUNT(*) as count FROM trips WHERE trip_status = 'In-Progress'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HQ Command Center | Hail Taxi</title>
    <link rel="stylesheet" href="admin_drivers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { padding: 0; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: var(--card-glass); backdrop-filter: blur(20px); border-right: 1px solid rgba(255,255,255,0.05); padding: 30px 20px; display: flex; flex-direction: column; }
        .sidebar h2 span { color: var(--amber-accent); font-weight: 800; }
        .sidebar a { color: var(--text-dim); text-decoration: none; padding: 15px; border-radius: 10px; margin-bottom: 5px; display: flex; align-items: center; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,204,0,0.1); color: var(--amber-accent); }
        .sidebar a i { margin-right: 15px; width: 20px; }

        .main-content { flex: 1; padding: 40px; overflow-y: auto; background: var(--bg-deep); position: relative; }

        .admin-profile-container { position: absolute; top: 30px; right: 40px; z-index: 1000; }
        .admin-profile { 
            display: flex; align-items: center; background: var(--card-glass); 
            padding: 8px 15px; border-radius: 30px; cursor: pointer; border: 1px solid rgba(255,255,255,0.05);
            transition: 0.3s;
        }
        .admin-profile:hover { border-color: var(--amber-accent); background: rgba(255,255,255,0.05); }
        .admin-profile img { width: 32px; border-radius: 50%; margin-right: 10px; border: 2px solid var(--amber-accent); }
        
        .profile-dropdown {
            position: absolute; top: 55px; right: 0; width: 200px;
            background: #161b2e; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5); padding: 10px 0;
            display: none;
            transform-origin: top right; animation: popIn 0.2s ease-out;
        }
        @keyframes popIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        
        .profile-dropdown.active { display: block; }
        .profile-dropdown a { 
            display: flex; align-items: center; padding: 12px 20px; color: var(--text-main); 
            text-decoration: none; font-size: 0.85rem; transition: 0.2s;
        }
        .profile-dropdown a i { margin-right: 12px; width: 15px; color: var(--amber-accent); }
        .profile-dropdown a:hover { background: rgba(255,255,255,0.05); color: var(--amber-accent); }
        .dropdown-divider { height: 1px; background: rgba(255,255,255,0.05); margin: 5px 0; }

        .live-indicator { height: 8px; width: 8px; background: #ff4d4d; border-radius: 50%; display: inline-block; margin-right: 8px; animation: blink 1.5s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-top: 30px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>HAIL<span>TAXI</span> HQ</h2>
        <a href="admin_dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="admin_fleet.php"><i class="fas fa-map-marked-alt"></i> Fleet Monitor</a>
        <a href="admin_drivers.php"><i class="fas fa-id-card"></i> Driver Management</a>
        <a href="admin_financials.php"><i class="fas fa-chart-pie"></i> Financials</a>
        <a href="admin_records.php"><i class="fas fa-history"></i> Trip Audit</a>
        <a href="admin_customers.php"><i class="fas fa-users"></i> Customers</a>
        <div style="margin-top: auto;"><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-power-off"></i> Sign Out</a></div>
    </div>

    <div class="main-content">
        <div class="admin-profile-container">
            <div class="admin-profile" id="profileTrigger">
                <img src="https://ui-avatars.com/api/?name=Admin&background=ffcc00&color=000" alt="Avatar">
                <span><?php echo htmlspecialchars($_SESSION['name'] ?? 'Super Admin'); ?></span>
                <i class="fas fa-chevron-down" style="margin-left: 10px; font-size: 0.7rem;"></i>
            </div>
            
            <div class="profile-dropdown" id="profileMenu">
                <a href="admin_settings.php"><i class="fas fa-user-cog"></i> Account Settings</a>
                <a href="admin_privacy.php"><i class="fas fa-shield-alt"></i> Privacy & Security</a>
                <div class="dropdown-divider"></div>
                <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <header class="page-header">
            <h1>HQ Command Center</h1>
            <p><span class="live-indicator"></span> System Live: Tracking <?php echo $active_drivers; ?> available drivers</p>
        </header>

        <div class="stats-grid">
            <div class="stat-card"><h3>Ongoing Trips</h3><div class="value"><?php echo $ongoing_trips; ?></div><div class="sub-text">In-Progress</div></div>
            <div class="stat-card"><h3>Active Fleet</h3><div class="value"><?php echo $active_drivers; ?></div><div class="sub-text">Drivers Online</div></div>
            <div class="stat-card"><h3>System Status</h3><div class="value" style="color: var(--success-neon); font-size: 1.1rem;">OPERATIONAL</div><div class="sub-text">All nodes healthy</div></div>
        </div>

        <div class="dashboard-grid">
            <div class="panel">
                <h3 style="margin-bottom: 20px;"><i class="fas fa-satellite"></i> Real-time Trip Dispatch</h3>
                <table>
                    <thead><tr><th>Customer</th><th>Destination</th><th>Status</th><th>Fare</th></tr></thead>
                    <tbody>
                        <?php if ($live_trips_res->num_rows > 0): while($row = $live_trips_res->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['customer']); ?></td>
                                <td><?php echo htmlspecialchars(substr($row['destination'], 0, 25)); ?>...</td>
                                <td><span class="status-pill <?php echo ($row['trip_status'] == 'In-Progress') ? 'paid' : ''; ?>"><?php echo $row['trip_status']; ?></span></td>
                                <td>KES <?php echo number_format($row['fare_amount'], 0); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="4" style="text-align:center; padding: 30px;">No active trips.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <h3 style="margin-bottom: 20px;"><i class="fas fa-bell"></i> Alerts</h3>
                <div style="font-size: 0.9rem; color: var(--text-dim);">
                    <p><b>Pending Driver Applications:</b></p>
                    <?php while($app = $pending_apps_res->fetch_assoc()): ?>
                        <div style="background: rgba(255,255,255,0.03); padding: 12px; border-radius: 8px; margin-bottom: 10px; border-left: 3px solid var(--amber-accent);">
                            <div style="color: #fff; font-weight: bold;"><?php echo $app['fullname']; ?></div>
                            <a href="admin_drivers.php" style="color: var(--amber-accent); font-size: 0.7rem; text-decoration:none;">Review Application →</a>
                        </div>
                    <?php endwhile; if ($pending_apps_res->num_rows == 0) echo '<p style="text-align:center; opacity: 0.5;">No pending tasks.</p>'; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="admin_profile.js"></script>
</body>
</html>