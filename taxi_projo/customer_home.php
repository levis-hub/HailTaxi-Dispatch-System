<?php
session_start();
require_once 'db.php';

// Security: Only Customers allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Customer') {
    header("Location: login.html");
    exit();
}

$username = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hail Taxi | Your Journey Starts Here</title>
    <link rel="stylesheet" href="customer_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="light-theme">
    <nav class="navbar">
        <div class="logo">HAIL<span>TAXI</span></div>
        
        <div class="nav-right">
            <button id="theme-toggle" class="theme-btn">
                <i class="fas fa-moon"></i>
            </button>
            
            <div class="profile-dropdown">
                <div class="profile-trigger" onclick="toggleDropdown()">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($username); ?>&background=f1c40f&color=001c3d" alt="Profile">
                    <span>Account</span>
                    <i class="fas fa-chevron-down"></i>
                </div>

                <ul id="dropdown-menu" class="dropdown-content">
                    <li><a href="profile_settings.php"><i class="fas fa-user-edit"></i> My Profile</a></li>
                    <li><a href="customer_trips.php"><i class="fas fa-history"></i> My Rides</a></li>
                    <li><a href="change_password.php"><i class="fas fa-key"></i> Security</a></li>
                    <hr>
                    <li><a href="logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="hero-section">
        <div class="hero-content">
            <h1>Welcome back, <?php echo explode(' ', $username)[0]; ?>!</h1>
            <p>Ready for your next destination? Fast, safe, and reliable rides at your fingertips.</p>
            
            <div class="action-cards">
                <a href="book_ride.php" class="card">
                    <i class="fas fa-car"></i>
                    <h3>Book a Ride</h3>
                </a>

                <a href="customer_trips.php" class="card" onclick="location.href='customer_trips.php'" style="cursor:pointer">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Past Trips</h3>
                </a>
            </div>
        </div>
    </main>

    <script>
        function toggleDropdown() {
            document.getElementById("dropdown-menu").classList.toggle("show");
        }

        // Theme Switcher Logic
        const themeBtn = document.getElementById('theme-toggle');
        themeBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme');
            const isDark = document.body.classList.contains('dark-theme');
            themeBtn.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        });

        // Close dropdown if clicked outside
        window.onclick = function(event) {
            if (!event.target.closest('.profile-dropdown')) {
                const dropdown = document.getElementById("dropdown-menu");
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove("show");
                }
            }
        }
    </script>
</body>
</html>