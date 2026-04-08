<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $action = $_POST['action']; 
    $status = ($action == 'approve') ? 'Active' : 'Rejected';

    // 1. Get Driver Info from Database
    $stmt = $conn->prepare("SELECT fullname, email FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $driver = $stmt->get_result()->fetch_assoc();

    // 2. Update Database Status
    $update = $conn->prepare("UPDATE users SET status = ? WHERE user_id = ?");
    $update->bind_param("si", $status, $user_id);

    if ($update->execute()) {
        // 3. Send the Email
        $mail = new PHPMailer(true);

        try {
            // SMTP Settings (Using Gmail as example)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your-email@gmail.com'; // Your email
            $mail->Password   = 'your-app-password';   // Your Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('no-reply@hailtaxi.com', 'Hail Taxi Admin');
            $mail->addAddress($driver['email'], $driver['fullname']);

            // Content
            $mail->isHTML(true);
            if ($status == 'Active') {
                $mail->Subject = 'Welcome to the Fleet! - Hail Taxi';
                $mail->Body    = "<h1>Congratulations, {$driver['fullname']}!</h1>
                                  <p>Your driver account has been <b>APPROVED</b>.</p>
                                  <p>You can now log in to your dashboard and start accepting rides.</p>";
            } else {
                $mail->Subject = 'Application Update - Hail Taxi';
                $mail->Body    = "<h1>Hello, {$driver['fullname']}</h1>
                                  <p>We regret to inform you that your application was not successful at this time.</p>";
            }

            $mail->send();
            echo "<script>alert('Driver updated and email sent!'); window.location='admin_drivers.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Status updated, but email failed: {$mail->ErrorInfo}'); window.location='admin_drivers.php';</script>";
        }
    }
}