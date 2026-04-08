<?php
session_start();
require_once 'db.php';

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Customer') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = ""; // To store success/error alerts

// 2. THE BRAIN: Handle "Save" Clicks
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Update Personal Info
    if (isset($_POST['update_info'])) {
        $name = mysqli_real_escape_string($conn, $_POST['fullname']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);

        $update_sql = "UPDATE users SET fullname=?, email=?, phone_number=? WHERE user_id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['fullname'] = $name;
            $message = "Profile updated successfully!";
        }
    }

    // Update Password Securely
    if (isset($_POST['update_password'])) {
        $pass = $_POST['new_password'];
        $conf = $_POST['confirm_password'];

        if ($pass === $conf) {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $pass_sql = "UPDATE users SET password_hash=? WHERE user_id=?";
            $stmt = $conn->prepare($pass_sql);
            $stmt->bind_param("si", $hashed, $user_id);
            $stmt->execute();
            $message = "Password changed successfully!";
        } else {
            $message = "Error: Passwords do not match.";
        }
    }
}

// 3. Fetch Fresh Data to display
$query = "SELECT fullname, email, phone_number FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account | Hail Taxi</title>
    <link rel="stylesheet" href="customer_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .settings-card {
            max-width: 550px;
            margin: 40px auto;
            padding: 40px;
            background: var(--card-bg);
            border-radius: 25px;
            border: 1px solid rgba(241, 196, 15, 0.2);
            box-shadow: var(--shadow);
        }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-color); }
        .form-group input {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid var(--primary);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-color);
            outline: none;
        }
        .btn-gold {
            background: var(--primary);
            color: #000b1a;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 800;
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(241, 196, 15, 0.4); }
        .alert { 
            padding: 15px; 
            background: rgba(241, 196, 15, 0.2); 
            border: 1px solid var(--primary); 
            border-radius: 10px; 
            margin-bottom: 20px; 
            text-align: center;
        }
    </style>
</head>
<body class="light-theme"> <nav class="navbar">
        <div class="logo" onclick="location.href='customer_home.php'" style="cursor:pointer">HAIL<span>TAXI</span></div>
        <button onclick="location.href='customer_home.php'" class="theme-btn"><i class="fas fa-home"></i></button>
    </nav>

    <div class="settings-card">
        <h2 style="text-align: center; margin-bottom: 30px;">MY SETTINGS</h2>

        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-phone"></i> Phone Number</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone_number']); ?>" required>
            </div>
            <button type="submit" name="update_info" class="btn-gold">UPDATE PROFILE</button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid rgba(241, 196, 15, 0.3);">

        <form method="POST">
            <h3 style="margin-bottom: 20px;">CHANGE PASSWORD</h3>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="update_password" class="btn-gold" style="background: transparent; border: 2px solid var(--primary); color: var(--primary);">SECURITY UPDATE</button>
        </form>
    </div>

    <script>
        // Copy your theme toggle script here to keep it working!
    </script>
</body>
</html>