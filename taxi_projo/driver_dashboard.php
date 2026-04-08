<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Driver') {
    header("Location: login.html");
    exit();
}

$driver_id = $_SESSION['user_id'];

/** * NEW: Joined query to get info from BOTH 'users' and 'drivers' table.
 * This is crucial for the toggle to work with the 'current_status' column.
 */
$sql = "SELECT u.*, d.current_status 
        FROM users u 
        JOIN drivers d ON u.user_id = d.driver_id 
        WHERE u.user_id = '$driver_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $driver = $result->fetch_assoc();
} else {
    die("Error: Driver profile not found. Please ensure driver is registered in the drivers table.");
}

// Check if there is an active trip from the URL
$trip_active = isset($_GET['trip_active']) && $_GET['trip_active'] == 'true';
$active_trip_id = isset($_GET['trip_id']) ? $_GET['trip_id'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driver Pro | Hail Taxi</title>
    <link rel="stylesheet" href="driver_style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Professional Job Alert Modal */
        #job-modal {
            display: none; position: fixed; z-index: 5000; left: 0; top: 0; 
            width: 100%; height: 100%; background: rgba(0,0,0,0.9);
            align-items: center; justify-content: center;
        }
        .modal-content {
            background: #1a1a1a; padding: 30px; border-radius: 15px; width: 90%;
            max-width: 400px; text-align: center; border: 2px solid #f1c40f; color: white;
        }
        .modal-content h2 { color: #f1c40f; margin-bottom: 20px; }
        .job-detail { background: #333; padding: 15px; border-radius: 8px; margin-bottom: 10px; text-align: left; }
        .job-detail i { color: #f1c40f; width: 25px; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .accept-btn { flex: 2; background: #27ae60; color: white; border: none; padding: 15px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .decline-btn { flex: 1; background: #c0392b; color: white; border: none; padding: 15px; border-radius: 8px; cursor: pointer; }

        /* --- Finish Trip Button Styling --- */
        .finish-trip-banner {
            position: fixed; bottom: 100px; left: 50%; transform: translateX(-50%);
            z-index: 4500; width: 90%; max-width: 400px;
        }
        .finish-btn {
            width: 100%; background: #f1c40f; color: #000; border: none; 
            padding: 20px; border-radius: 50px; font-weight: 900; 
            font-size: 1.1em; cursor: pointer; box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transition: transform 0.2s;
        }
        .finish-btn:active { transform: scale(0.95); }
    </style>
</head>
<body class="dark-theme" id="main-body">

    <div id="job-modal">
        <div class="modal-content">
            <i class="fas fa-bell fa-3x" style="color: #f1c40f; margin-bottom: 15px;"></i>
            <h2>New Ride Request!</h2>
            <div class="job-detail">
                <p><i class="fas fa-map-marker-alt"></i> <b>From:</b> <span id="job-pickup">---</span></p>
                <p><i class="fas fa-flag-checkered"></i> <b>To:</b> <span id="job-dest">---</span></p>
                <p><i class="fas fa-money-bill-wave"></i> <b>Fare:</b> <span id="job-fare">KES 0.00</span></p>
            </div>
            <div class="btn-group">
                <button class="accept-btn" onclick="acceptJob()">ACCEPT RIDE</button>
                <button class="decline-btn" onclick="closeModal()">DECLINE</button>
            </div>
        </div>
    </div>

    <?php if ($trip_active): ?>
    <div class="finish-trip-banner">
        <button class="finish-btn" onclick="finishTrip(<?php echo $active_trip_id; ?>)">
            <i class="fas fa-check-circle"></i> COMPLETE TRIP
        </button>
    </div>
    <?php endif; ?>

    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">HAIL<span>TAXI</span></div>
                <button id="theme-toggle" class="theme-btn"><i class="fas fa-sun"></i></button>
            </div>

            <div class="driver-card">
                <div class="profile-pic"><i class="fas fa-user-circle"></i></div>
                <h4><?php echo htmlspecialchars($driver['fullname']); ?></h4>
                <div class="driver-rating"><i class="fas fa-star"></i> 4.8</div>
            </div>

            <nav class="side-menu">
                <a href="#" class="active"><i class="fas fa-home"></i> Home</a>
                <a href="driver_trips.php"><i class="fas fa-history"></i> Trip History</a>
                <a href="driver_earnings.php"><i class="fas fa-wallet"></i> Earnings</a>
                <a href="driver_profile.php"><i class="fas fa-user-edit"></i> Account Settings</a>
            </nav>

            <div class="sidebar-footer">
                <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <div id="offline-blur" class="map-overlay">
                <div class="overlay-text">
                    <i class="fas fa-parking"></i>
                    <h2>System Paused</h2>
                    <p>Go online to see passengers nearby.</p>
                </div>
            </div>
            
            <div id="map"></div>

            <div class="bottom-controls">
                <div class="status-indicator">
                    <span id="status-text"><?php echo strtoupper($driver['current_status']); ?></span>
                    <label class="switch">
                        <input type="checkbox" id="work-toggle" <?php echo ($driver['current_status'] == 'Available' ? 'checked' : ''); ?>>
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        function finishTrip(tripId) {
            if(confirm("Confirm: Passenger has been dropped off?")) {
                window.location.href = `finish_trip.php?trip_id=${tripId}`;
            }
        }

        let activeJobId = null;
        setInterval(() => {
            if (workToggle.checked && !window.location.search.includes('trip_active=true')) { 
                fetch('check_new_jobs.php')
                    .then(res => res.json())
                    .then(data => {
                        if (data.new_job) {
                            activeJobId = data.trip_id;
                            document.getElementById('job-pickup').innerText = data.pickup;
                            document.getElementById('job-dest').innerText = data.destination;
                            document.getElementById('job-fare').innerText = "KES " + data.fare;
                            document.getElementById('job-modal').style.display = 'flex';
                        }
                    });
            }
        }, 5000);

        function acceptJob() {
            window.location.href = `accept_trip.php?trip_id=${activeJobId}`;
        }

        function closeModal() {
            document.getElementById('job-modal').style.display = 'none';
        }

        const body = document.getElementById('main-body');
        const themeBtn = document.getElementById('theme-toggle');
        const workToggle = document.getElementById('work-toggle');
        const blurLayer = document.getElementById('offline-blur');
        const statusLabel = document.getElementById('status-text');

        themeBtn.onclick = () => {
            body.classList.toggle('light-theme');
            body.classList.toggle('dark-theme');
            const isLight = body.classList.contains('light-theme');
            themeBtn.innerHTML = isLight ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
        };

        function updateUI() {
            if (workToggle.checked) {
                blurLayer.style.display = 'none';
                statusLabel.innerText = "ONLINE";
                statusLabel.style.color = "#27ae60";
            } else {
                blurLayer.style.display = 'flex';
                statusLabel.innerText = "OFFLINE";
                statusLabel.style.color = "#e74c3c";
            }
        }

        /** * TOGGLE LOGIC:
         * Maps checkbox 'true' to 'Available' and 'false' to 'Offline'
         */
        workToggle.addEventListener('change', () => {
            const statusValue = workToggle.checked ? 'Available' : 'Offline';
            updateUI(); 
            
            fetch(`update_driver_status.php?status=${statusValue}`)
                .then(response => response.text())
                .then(data => {
                    if (data.trim() !== "Success") {
                        alert("Database sync failed. Status stayed as: " + data);
                        workToggle.checked = !workToggle.checked; 
                        updateUI();
                    }
                });
        });

        // Map Initialization
        var map = L.map('map').setView([-1.286389, 36.817223], 13);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);
        updateUI();

        // --- NAVIGATION LOGIC ---
        const urlParams = new URLSearchParams(window.location.search);
        const isTripActive = urlParams.get('trip_active');

        if (isTripActive) {
            fetch(`get_active_trip_details.php?trip_id=${urlParams.get('trip_id')}`)
                .then(res => res.json())
                .then(trip => {
                    const customerCoords = trip.pickup_coords.split(',');
                    const customerLat = parseFloat(customerCoords[0]);
                    const customerLng = parseFloat(customerCoords[1]);

                    navigator.geolocation.getCurrentPosition(p => {
                        const driverLat = p.coords.latitude;
                        const driverLng = p.coords.longitude;

                        L.Routing.control({
                            waypoints: [
                                L.latLng(driverLat, driverLng),
                                L.latLng(customerLat, customerLng)
                            ],
                            routeWhileDragging: false,
                            createMarker: function(i, wp) {
                                return L.marker(wp.latLng).bindPopup(i === 0 ? "You" : "Customer Pickup");
                            }
                        }).addTo(map);

                        map.fitBounds([[driverLat, driverLng], [customerLat, customerLng]]);
                    });
                });
        }
    </script>
</body>
</html>