<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy & Security | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_drivers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: var(--card-glass); backdrop-filter: blur(20px); border-right: 1px solid rgba(255,255,255,0.05); padding: 30px 20px; display: flex; flex-direction: column; }
        .sidebar h2 span { color: var(--amber-accent); font-weight: 800; }
        .sidebar a { color: var(--text-dim); text-decoration: none; padding: 15px; border-radius: 10px; margin-bottom: 5px; display: flex; align-items: center; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,204,0,0.1); color: var(--amber-accent); }
        .sidebar a i { margin-right: 15px; width: 20px; }

        .main-content { flex: 1; padding: 40px; overflow-y: auto; background: var(--bg-deep); position: relative; }

        /* Dropdown Styling (For Consistency) */
        .admin-profile-container { position: absolute; top: 30px; right: 40px; z-index: 1000; }
        .admin-profile { display: flex; align-items: center; background: var(--card-glass); padding: 8px 15px; border-radius: 30px; cursor: pointer; border: 1px solid rgba(255,255,255,0.05); transition: 0.3s; }
        .admin-profile:hover { border-color: var(--amber-accent); }
        .admin-profile img { width: 32px; border-radius: 50%; margin-right: 10px; border: 2px solid var(--amber-accent); }
        .profile-dropdown { position: absolute; top: 55px; right: 0; width: 200px; background: #161b2e; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 10px 25px rgba(0,0,0,0.5); padding: 10px 0; display: none; }
        .profile-dropdown.active { display: block; }
        .profile-dropdown a { display: flex; align-items: center; padding: 12px 20px; color: var(--text-main); text-decoration: none; font-size: 0.85rem; }
        .profile-dropdown a:hover { background: rgba(255,255,255,0.05); color: var(--amber-accent); }
        
        .security-row { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .switch { position: relative; display: inline-block; width: 40px; height: 20px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #333; transition: .4s; border-radius: 20px; }
        .slider:before { position: absolute; content: ""; height: 14px; width: 14px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--amber-accent); }
        input:checked + .slider:before { transform: translateX(20px); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>HAIL<span>TAXI</span> HQ</h2>
        <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="admin_settings.php"><i class="fas fa-user-cog"></i> Account Settings</a>
        <a href="admin_privacy.php" class="active"><i class="fas fa-shield-alt"></i> Privacy & Security</a>
        <div style="margin-top: auto;"><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-power-off"></i> Sign Out</a></div>
    </div>

    <div class="main-content">
        <div class="admin-profile-container">
            <div class="admin-profile" id="profileTrigger">
                <img src="https://ui-avatars.com/api/?name=Admin&background=ffcc00&color=000" alt="Avatar">
                <span>admin</span>
                <i class="fas fa-chevron-down" style="margin-left: 10px; font-size: 0.7rem;"></i>
            </div>
            <div class="profile-dropdown" id="profileMenu">
                <a href="admin_settings.php"><i class="fas fa-user-cog"></i> Account Settings</a>
                <a href="admin_privacy.php"><i class="fas fa-shield-alt"></i> Privacy & Security</a>
                <div class="dropdown-divider" style="height:1px; background:rgba(255,255,255,0.1); margin:5px 0;"></div>
                <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <header class="page-header">
            <h1>Privacy & Security</h1>
            <p>Advanced system protection and access logs</p>
        </header>

        <div class="panel">
            <h3 style="color: var(--amber-accent); margin-top: 0;">System Protection</h3>
            <div class="security-row">
                <div>
                    <div style="font-weight: bold;">Two-Factor Authentication (2FA)</div>
                    <div style="font-size: 0.8rem; color: var(--text-dim);">Extra layer of security for admin login.</div>
                </div>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <div class="security-row">
                <div>
                    <div style="font-weight: bold;">Session Persistence</div>
                    <div style="font-size: 0.8rem; color: var(--text-dim);">Keep the session active on this device.</div>
                </div>
                <label class="switch"><input type="checkbox" checked><span class="slider"></span></label>
            </div>
        </div>

        <div class="panel" style="margin-top: 30px;">
            <h3 style="color: var(--amber-accent); margin-top: 0;">Recent Access Logs</h3>
            <table>
                <thead>
                    <tr><th>Browser</th><th>IP Address</th><th>Timeline</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Chrome / Windows</td>
                        <td>127.0.0.1</td>
                        <td>Active Now</td>
                        <td><span class="status-pill paid">CURRENT</span></td>
                    </tr>
                    <tr>
                        <td>Firefox / Linux</td>
                        <td>192.168.100.4</td>
                        <td>2 Days Ago</td>
                        <td><span class="status-pill">EXPIRED</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="panel" style="margin-top: 30px; border: 1px solid rgba(255, 77, 77, 0.3);">
            <h3 style="color: #ff4d4d; margin-top: 0;">System Purge</h3>
            <p style="font-size: 0.85rem; color: var(--text-dim);">Reset system logs and clear old audit trails. This cannot be undone.</p>
            <button onclick="alert('System Logs Purged Successfully!')" style="background: none; border: 1px solid #ff4d4d; color: #ff4d4d; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold;">
                PURGE DATA
            </button>
        </div>
    </div>

    <script src="admin_profile.js"></script>
</body>
</html>