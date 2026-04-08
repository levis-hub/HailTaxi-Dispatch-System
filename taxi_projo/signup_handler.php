<?php
// 1. Connect to the database bridge
require_once 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Validation
    if ($_POST['password'] !== $_POST['confirm_password']) {
        die("Error: Passwords do not match!");
    }

    // 2. Capture and Clean Data
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Driver-specific data (National ID included now)
    $nat_id  = isset($_POST['national_id']) ? mysqli_real_escape_string($conn, $_POST['national_id']) : null;
    $license = isset($_POST['license_number']) ? mysqli_real_escape_string($conn, $_POST['license_number']) : null;
    $plate   = isset($_POST['plate_number']) ? mysqli_real_escape_string($conn, $_POST['plate_number']) : null;

    $conn->begin_transaction();

    try {
        // 3. Insert into Users Table (Including Email)
        $sql1 = "INSERT INTO users (fullname, email, phone_number, password, user_role) 
                 VALUES ('$fullname', '$email', '$phone', '$password', '$role')";
        $conn->query($sql1);
        $user_id = $conn->insert_id;

        // 4. If Driver, Insert into Drivers Table (Including National ID)
        if ($role === 'Driver') {
            $sql2 = "INSERT INTO drivers (driver_id, national_id, license_number, plate_number, current_location) 
                     VALUES ('$user_id', '$nat_id', '$license', '$plate', POINT(0, 0))";
            $conn->query($sql2);
        }

        $conn->commit();
        echo "Success! Your account is ready. <a href='login.html'>Login here</a>";

    } catch (Exception $e) {
        $conn->rollback();
        // Friendly error for duplicates
        if ($conn->errno == 1062) {
            echo "Error: Email, Phone, National ID, or Plate is already in our system.";
        } else {
            echo "Registration failed: " . $e->getMessage();
        }
    }
}
$conn->close();
?>