<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capture Identity
    $identity = mysqli_real_escape_string($conn, $_POST['login_identity']);
    $password = $_POST['password'];

    // 2. Fetch User
    $sql = "SELECT * FROM users WHERE email = '$identity' OR phone_number = '$identity'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // 3. Verify Password
        if (password_verify($password, $user['password'])) {
            
            // SECURITY CHECK FOR DRIVERS
            if ($user['user_role'] === 'Driver') {
                // Only block if they are truly "Pending" or "Rejected"
                if ($user['status'] === 'Pending') {
                    echo "<script>alert('Your account is awaiting Admin approval.'); window.location='login.html';</script>";
                    exit();
                } elseif ($user['status'] === 'Rejected') {
                    echo "<script>alert('Your application was not successful. Contact support for details.'); window.location='login.html';</script>";
                    exit();
                }
                // If they are 'Offline' or 'Active', the code will continue below
            }

            // SUCCESS: Set Sessions
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['user_role'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['name'] = $user['fullname']; 

            // 4. Redirect based on role
            if ($user['user_role'] === 'Admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['user_role'] === 'Driver') {
                header("Location: driver_dashboard.php");
            } else {
                header("Location: customer_home.php"); 
            }
            exit(); 
        } else {
            echo "<script>alert('Invalid password.'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('No account found.'); window.location='register.html';</script>";
    }
}
$conn->close();
?>