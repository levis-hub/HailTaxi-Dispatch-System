<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Driver') {
    header("Location: login.html");
    exit();
}

$driver_id = $_SESSION['user_id'];

// Handle profile update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $new_phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $update_sql = "UPDATE users SET fullname = '$new_name', phone_number = '$new_phone' WHERE user_id = '$driver_id'";
    if ($conn->query($update_sql)) {
        $_SESSION['fullname'] = $new_name; // Update session name
        $success = "Profile updated successfully!";
    }
}

// Fetch current driver details
$driver = $conn->query("SELECT * FROM users WHERE user_id = '$driver_id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings | Hail Taxi</title>
    <link rel="stylesheet" href="driver_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-container { max-width: 600px; margin: 50px auto; padding: 30px; background: #00162d; border-radius: 15px; border: 1px solid var(--gold); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: var(--gold); font-weight: bold; }
        input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #333; background: #000b1a; color: white; }
        input[readonly] { opacity: 0.6; cursor: not-allowed; background: #111; }
        .btn-save { background: var(--gold); color: black; border: none; padding: 15px 30px; border-radius: 8px; font-weight: 800; cursor: pointer; width: 100%; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; background: #27ae60; color: white; text-align: center; }
    </style>
</head>
<body class="dark-theme">

    <div class="profile-container">
        <h2 style="text-align:center; color: var(--gold);"><i class="fas fa-user-cog"></i> Account Settings</h2>
        
        <?php if(isset($success)) echo "<div class='alert'>$success</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?php echo $driver['fullname']; ?>" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" value="<?php echo $driver['email']; ?>" readonly>
                <small style="color: #888;">Email cannot be changed manually.</small>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?php echo $driver['phone_number']; ?>" required>
            </div>

            <div class="form-group">
                <label>Vehicle Plate Number</label>
                <input type="text" value="KDA 123X (Sample)" readonly>
            </div>

            <button type="submit" class="btn-save">UPDATE PROFILE</button>
        </form>

        <div style="margin-top: 30px; text-align: center;">
            <a href="driver_dashboard.php" style="color: var(--gold); text-decoration: none;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

</body>
</html>