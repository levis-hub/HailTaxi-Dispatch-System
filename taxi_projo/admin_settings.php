<?php
session_start();
require_once 'db.php';

// Security check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

$admin_id = $_SESSION['user_id'];
$msg = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = $_POST['fullname'];
        $phone = $_POST['phone'];
        
        $sql = "UPDATE users SET fullname = ?, phone_number = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $phone, $admin_id);
        
        if ($stmt->execute()) {
            $_SESSION['name'] = $name; // Update session so header changes immediately
            $msg = "Profile updated successfully!";
        }
    }
}

// Fetch current admin data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin_data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_drivers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: var(--card-glass); backdrop-filter: blur(20px); border-right: 1px solid rgba(255,255,255,0.05); padding: 30px 20px; display: flex; flex-direction: column; }
        .main-content { flex: 1; padding: 40px; overflow-y: auto; background: var(--bg-deep); }
        
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: var(--text-dim); font-size: 0.8rem; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input { 
            width: 100%; padding: 12px; background: rgba(255,255,255,0.05); 
            border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #fff; outline: none;
        }
        .form-group input:focus { border-color: var(--amber-accent); }
        
        .btn-save { background: var(--amber-accent); color: #000; border: none; padding: 12px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        
        .alert-success { background: rgba(0, 255, 157, 0.1); color: var(--success-neon); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid var(--success-neon); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>HAIL<span>TAXI</span> HQ</h2>
        <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="admin_financials.php"><i class="fas fa-chart-pie"></i> Financials</a>
        <a href="admin_settings.php" class="active"><i class="fas fa-user-cog"></i> Settings</a>
        <div style="margin-top: auto;"><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-power-off"></i> Sign Out</a></div>
    </div>

    <div class="main-content">
        <header class="page-header">
            <h1>Account Settings</h1>
            <p>Manage your administrative profile and security</p>
        </header>

        <?php if($msg): ?>
            <div class="alert-success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="settings-grid">
            <div class="panel">
                <h3 style="margin-top:0; color:var(--amber-accent);"><i class="fas fa-user-circle"></i> Personal Profile</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" value="<?php echo htmlspecialchars($admin_data['fullname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($admin_data['phone_number']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn-save">Save Changes</button>
                </form>
            </div>

            <div class="panel">
                <h3 style="margin-top:0; color:var(--amber-accent);"><i class="fas fa-shield-alt"></i> Security</h3>
                <form action="change_password.php" method="POST">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="old_pass" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_pass" placeholder="Enter new password">
                    </div>
                    <button type="submit" class="btn-save" style="background:none; border:1px solid var(--amber-accent); color:var(--amber-accent);">Update Password</button>
                </form>
            </div>
            
            <div class="panel" style="grid-column: span 2;">
                <h3 style="margin-top:0; color:var(--text-dim);">Administrative Privileges</h3>
                <div style="display: flex; gap: 40px; font-size: 0.9rem;">
                    <div><span style="color:var(--text-dim);">Role:</span> <b style="color:var(--amber-accent);">SUPER ADMIN</b></div>
                    <div><span style="color:var(--text-dim);">Account Status:</span> <b style="color:var(--success-neon);">VERIFIED</b></div>
                    <div><span style="color:var(--text-dim);">Access Level:</span> <b>Full System Control</b></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>