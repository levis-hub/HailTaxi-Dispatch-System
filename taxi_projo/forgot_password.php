<?php
session_start();
require_once 'db.php';
require_once 'mail_config.php';

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $conn->real_escape_string($_POST['email']);
    
    // 1. Check if email exists in our system
    $check = $conn->query("SELECT fullname FROM users WHERE email = '$email'");
    
    if ($check->num_rows > 0) {
        $user = $check->fetch_assoc();
        $code = rand(100000, 999999); // Generate the 6-digit PIN
        
        // 2. Store in session to verify on the next page
        $_SESSION['reset_code'] = $code;
        $_SESSION['reset_email'] = $email;
        $_SESSION['code_time'] = time(); // Optional: used for 10-minute expiry

        // 3. The Email Content
        $subject = "Security Alert: Password Reset Code";
        $body = "
            <h3 style='color: #fff;'>Password Reset Requested</h3>
            <p>Hello " . $user['fullname'] . ",</p>
            <p>Use the code below to verify your identity and reset your Hail Taxi password:</p>
            <div style='background: #1a1f2e; border: 1px solid #ffcc00; padding: 20px; text-align: center; border-radius: 10px;'>
                <span style='font-size: 2.5rem; font-weight: 800; color: #ffcc00; letter-spacing: 10px;'>$code</span>
            </div>
            <p style='color: #94a3b8; font-size: 0.8rem; margin-top: 20px;'>If you did not request this, please ignore this email.</p>
        ";

        if (sendHailEmail($email, $user['fullname'], $subject, $body)) {
            // Redirect to the verification page
            header("Location: verify_code.php");
            exit();
        } else {
            $message = "Mail server error. Please try again later.";
            $status = "error";
        }
    } else {
        $message = "No account found with that email address.";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Hail Taxi</title>
    <link rel="stylesheet" href="auth.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #080a10; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }
        .reset-box { 
            background: rgba(25, 30, 45, 0.7); padding: 40px; border-radius: 24px; 
            width: 100%; max-width: 400px; backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 204, 0, 0.1); text-align: center;
        }
        .icon-box { color: #ffcc00; font-size: 3rem; margin-bottom: 20px; }
        h2 { color: #fff; margin: 0 0 10px 0; }
        p { color: #94a3b8; font-size: 0.9rem; margin-bottom: 30px; }
        
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; color: #e0e6ed; margin-bottom: 8px; font-size: 0.8rem; text-transform: uppercase; }
        .input-group input { 
            width: 100%; padding: 12px; background: rgba(255,255,255,0.05); 
            border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #fff; outline: none; box-sizing: border-box;
        }
        .input-group input:focus { border-color: #ffcc00; }
        
        .btn-reset { 
            width: 100%; padding: 14px; background: #ffcc00; border: none; 
            border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-reset:hover { background: #fff; transform: translateY(-2px); }
        
        .error-msg { color: #ff4d4d; font-size: 0.85rem; margin-bottom: 20px; background: rgba(255,77,77,0.1); padding: 10px; border-radius: 5px; border: 1px solid #ff4d4d; }
    </style>
</head>
<body>

    <div class="reset-box">
        <div class="icon-box"><i class="fas fa-lock-open"></i></div>
        <h2>Forgot Password?</h2>
        <p>Enter your email and we'll send you a 6-digit recovery code.</p>

        <?php if($message): ?>
            <div class="error-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="forgot_password.php" method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="levis@example.com" required>
            </div>
            <button type="submit" class="btn-reset">SEND RECOVERY CODE</button>
        </form>
        
        <div style="margin-top: 25px;">
            <a href="login.html" style="color: #94a3b8; text-decoration: none; font-size: 0.85rem;">← Back to Login</a>
        </div>
    </div>

</body>
</html>