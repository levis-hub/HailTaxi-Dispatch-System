<?php
session_start();
require_once 'db.php';

$trip_id = $_GET['trip_id'] ?? 0;
$rating = $_GET['rating'] ?? 5;
// Default status is 'input' so the user ALWAYS sees the box first
$status = $_GET['status'] ?? 'input'; 

$query = "SELECT t.fare_amount, u.phone_number, u.fullname FROM trips t 
          JOIN users u ON t.customer_id = u.user_id WHERE t.trip_id = '$trip_id'";
$res = $conn->query($query)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>M-Pesa Gateway | Hail Taxi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #080a10; color: white; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .payment-card { background: rgba(25, 30, 45, 0.9); padding: 40px; border-radius: 25px; width: 400px; text-align: center; border: 1px solid rgba(255, 204, 0, 0.1); }
        .mpesa-logo { width: 100px; background: white; padding: 10px; border-radius: 12px; margin-bottom: 20px; }
        .pay-btn { width: 100%; padding: 18px; background: #2ecc71; border: none; border-radius: 15px; color: white; font-weight: bold; cursor: pointer; margin-top: 20px; }
        .spinner { font-size: 3rem; color: #f1c40f; margin-bottom: 20px; animation: spin 2s infinite linear; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        input { width: 100%; padding: 15px; background: #1a1f2e; border: 1px solid #333; border-radius: 12px; color: white; text-align: center; font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="payment-card">
    <?php if ($status === 'verifying'): ?>
        <div id="loading-view">
            <i class="fas fa-circle-notch fa-spin spinner"></i>
            <h3>Verifying M-Pesa Payment...</h3>
            <p style="color: #94a3b8;">Simulating phone prompt for Trip #<?php echo $trip_id; ?></p>
        </div>

        <div id="done-view" style="display:none;">
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #2ecc71; margin-bottom: 20px; display:block;"></i>
            <h2>Payment Successful!</h2>
            <button onclick="location.href='customer_home.php'" class="pay-btn" style="background:#ffcc00; color:#000;">BACK TO HOME</button>
        </div>

        <script>
            setTimeout(function() {
                document.getElementById('loading-view').style.display = 'none';
                document.getElementById('done-view').style.display = 'block';
            }, 4000);
        </script>

    <?php else: ?>
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/M-PESA_Logo-01.svg/512px-M-PESA_Logo-01.svg.png" class="mpesa-logo">
        <h2 style="margin-bottom:25px;">KES <?php echo number_format($res['fare_amount'] ?? 0, 2); ?></h2>

        <form action="stk_push.php" method="GET">
            <input type="hidden" name="trip_id" value="<?php echo $trip_id; ?>">
            <input type="hidden" name="rating" value="<?php echo $rating; ?>">
            
            <label style="display:block; text-align:left; font-size:0.75rem; color:#94a3b8; margin-bottom:5px;">CONFIRM YOUR M-PESA NUMBER</label>
            <input type="text" name="phone" value="<?php echo $res['phone_number'] ?? ''; ?>" required>
            
            <button type="submit" class="pay-btn">CONFIRM & PAY</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>