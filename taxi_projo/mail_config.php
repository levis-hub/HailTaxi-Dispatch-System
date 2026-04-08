<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// Adjusted to match your InfinityFree folder name
require 'phpmailler/Exception.php';
require 'phpmailler/PHPMailer.php';
require 'phpmailler/SMTP.php';
function sendHailEmail($toEmail, $toName, $subject, $messageHTML) {
    $mail = new PHPMailer(true);

    try {
        // --- SMTP Server Settings ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // --- YOUR GOOGLE DETAILS ---
        $mail->Username   = 'hailtaxiproject@gmail.com'; // Your actual Gmail
        $mail->Password   = 'lwqlouknuboldaqy';   // The 16-digit App Password 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- Sender & Receiver ---
        $mail->setFrom('hailtaxiproject@gmail.com', 'Hail Taxi HQ');
        $mail->addAddress($toEmail, $toName);

        // --- The Email Content ---
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; background: #080a10; color: #e0e6ed; padding: 30px; border-radius: 15px;'>
                <h2 style='color: #ffcc00;'>HAIL TAXI HQ</h2>
                <hr style='border: 0; border-top: 1px solid rgba(255,255,255,0.1);'>
                <div style='padding: 20px 0;'>
                    $messageHTML
                </div>
                <p style='font-size: 0.8rem; color: #94a3b8;'>This is an automated message from the Hail Taxi Command Center.</p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
    // This will print the exact error on your screen
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    exit;
}
}
?>