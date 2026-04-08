<?php
session_start();
require_once 'db.php';

$message = "";
$step = 1; // Step 1: Verify Code, Step 2: New Password

// --- Step 1: Logic to Check the 6-Digit Code ---
if (isset($_POST['verify_action'])) {
    $input_code = $_POST['digit_code'];
    
    if ($input_code == $_SESSION['reset_code']) {
        $step = 2; // Code matched! Move to password reset
    } else {
        $message = "Invalid verification code. Please check your email.";
    }
}

// --- Step 2: Logic to Update the Password ---
if (isset($_POST['reset_password_action'])) {
    $new_pass = $_POST['new_password'];
    $conf_pass = $_POST['confirm_password'];
    $email = $_SESSION['reset_email'];

    if ($new_pass === $conf_pass) {
        // Hash the password for security
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        
        $update = $conn->query("UPDATE users SET password = '$hashed_pass' WHERE email = '$email'");
        
        if ($update) {
            // Clear session and redirect to login
            session_destroy();
            header("Location: login.html?status=reset_success");
            exit();
        } else {
            $message = "Database error. Could not update password.";
            $step = 2;
        }
    } else {
        $message = "Passwords do not match.";
        $step = 2;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Identity | Hail Taxi</title>
    <link rel="stylesheet" href="auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #080a10; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }
        .verify-box { 
            background: rgba(25, 30, 45, 0.7); padding: 40px; border-radius: 24px; 
            width: 100%; max-width: 400px; backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 204, 0, 0.1); text-align: center;
        }
        .icon-box { color: #00ff9d; font-size: 3rem; margin-bottom: 20px; }
        h2 { color: #fff; margin: 0 0 10px 0; }
        p { color: #94a3b8; font-size: 0.9rem; margin-bottom: 30px; }
        
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; color: #e0e6ed; margin-bottom: 8px; font-size: 0.8rem; text-transform: uppercase; }
        .input-group input { 
            width: 100%; padding: 14px; background: rgba(255,255,255,0.05); 
            border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #fff; outline: none; box-sizing: border-box;
            text-align: center; font-size: 1.2rem; letter-spacing: 5px;
        }
        .input-group input:focus { border-color: #00ff9d; }
        
        .btn-action { 
            width: 100%; padding: 14px; background: #00ff9d; border: none; 
            border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; color: #000;
        }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 255, 157, 0.3); }
        
        .error-msg { color: #ff4d4d; font-size: 0.85rem; margin-bottom: 20px; background: rgba(255,77,77,0.1); padding: 10px; border-radius: 5px; border: 1px solid #ff4d4d; }
    </style>
</head>
<body>

    <div class="verify-box">
        <?php if ($step == 1): ?>
            <div class="icon-box"><i class="fas fa-envelope-open-text"></i></div>
            <h2>Verify Code</h2>
            <p>We've sent a 6-digit code to <b><?php echo $_SESSION['reset_email']; ?></b></p>

            <?php if($message): ?>
                <div class="error-msg"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="verify_code.php" method="POST">
                <div class="input-group">
                    <label>Enter 6-Digit Code</label>
                    <input type="text" name="digit_code" placeholder="000000" maxlength="6" required>
                </div>
                <button type="submit" name="verify_action" class="btn-action">VERIFY CODE</button>
            </form>

        <?php else: ?>
            <div class="icon-box" style="color: #ffcc00;"><i class="fas fa-key"></i></div>
            <h2>New Password</h2>
            <p>Identity verified. Please choose a strong new password.</p>

            <?php if($message): ?>
                <div class="error-msg"><?php echo $message; ?></div>
            <?php endif; ?>

            <form action="verify_code.php" method="POST">
                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="••••••••" style="letter-spacing: normal; text-align: left;" required>
                </div>
                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" style="letter-spacing: normal; text-align: left;" required>
                </div>
                <button type="submit" name="reset_password_action" class="btn-action" style="background: #ffcc00;">RESET PASSWORD</button>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>