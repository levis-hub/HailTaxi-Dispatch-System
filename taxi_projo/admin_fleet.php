<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html"); exit();
}

// Initial Data Fetch for Page Load
$drivers_res = $conn->query("SELECT u.fullname, u.phone_number, (SELECT COUNT(*) FROM trips WHERE driver_id = u.user_id AND trip_status = 'In-Progress') as is_busy FROM users u WHERE u.user_role = 'Driver' AND u.status = 'Active'");
$trips_res = $conn->query("SELECT t.*, u.fullname as client_name FROM trips t JOIN users u ON t.customer_id = u.user_id WHERE t.trip_status IN ('Pending', 'In-Progress')");
$emergencies = $conn->query("SELECT a.*, u.fullname FROM emergency_alerts a JOIN users u ON a.driver_id = u.user_id WHERE a.status = 'Unresolved'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fleet Live Monitor | Hail Taxi</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="fleet_style.css">
    
    <style>
        /* --- HIGH SENSITIVITY OVERLAY STYLES --- */
        .admin-nav-overlay {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999; /* Higher than map and stats */
            pointer-events: auto;
        }

        .btn-back-hq {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(0, 11, 26, 0.8); /* Match your Onyx theme */
            color: #fff;
            border: 1px solid rgba(241, 196, 15, 0.5); /* Gold border */
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .btn-back-hq:hover {
            background: rgba(241, 196, 15, 0.1);
            border-color: #f1c40f;
            box-shadow: 0 0 20px rgba(241, 196, 15, 0.4); /* Gold Glow */
            transform: translateY(-2px);
        }

        /* Adjusting existing fleet-stats to not hit the button */
        .fleet-stats {
            margin-top: 60px !important; /* Push down to clear the button */
        }
    </style>
</head>
<body class="dark-theme">

    <div class="admin-nav-overlay no-print">
        <a href="admin_dashboard.php" class="btn-back-hq">
            <i class="fas fa-th-large"></i> BACK TO HQ
        </a>
    </div>

    <div class="fleet-wrapper">
        <div class="fleet-stats">
            <div class="stat">Online Drivers <span id="driver-count"><?php echo $drivers_res->num_rows; ?></span></div>
            <div class="stat">Active Trips <span id="trip-count"><?php echo $trips_res->num_rows; ?></span></div>
            <div class="stat danger">Emergencies <span id="alert-count"><?php echo $emergencies->num_rows; ?></span></div>
        </div>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // 1. Setup Map with Interactivity Enabled
        var map = L.map('map', {
            zoomControl: true,
            scrollWheelZoom: true,
            dragging: true
        }).setView([-1.148, 36.961], 14); // Centered on Ruiru Area

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // Layers for Real-Time Updating
        var driverLayer = L.layerGroup().addTo(map);
        var clientLayer = L.layerGroup().addTo(map);

        // 2. The "Real-Time" Data Engine
        function updateFleet() {
            fetch('get_fleet_data.php') 
                .then(response => response.json())
                .then(data => {
                    // Update Stats
                    document.getElementById('driver-count').innerText = data.drivers.length;
                    document.getElementById('trip-count').innerText = data.trips.length;
                    document.getElementById('alert-count').innerText = data.alerts.length;

                    // Clear and Redraw Drivers (Green/Gold)
                    driverLayer.clearLayers();
                    data.drivers.forEach(d => {
                        let color = d.is_busy > 0 ? '#f1c40f' : '#2ecc71'; 
                        L.marker([d.lat, d.lng], {
                            icon: L.divIcon({
                                className: 'custom-icon',
                                html: `<i class="fas fa-taxi" style="color:${color}; font-size:24px; filter: drop-shadow(0 0 5px ${color});"></i>`
                            })
                        }).addTo(driverLayer).bindPopup(`Driver: ${d.name}`);
                    });

                    // Clear and Redraw Clients (Blue)
                    clientLayer.clearLayers();
                    data.trips.forEach(t => {
                        L.marker([t.lat, t.lng], {
                            icon: L.divIcon({
                                className: 'custom-icon',
                                html: html = `<i class="fas fa-user-circle" style="color:#3498db; font-size:24px; filter: drop-shadow(0 0 5px #3498db);"></i>`
                            })
                        }).addTo(clientLayer).bindPopup(`Client: ${t.name}`);
                    });
                });
        }

        // Run every 5 seconds for "Real Time" feel
        setInterval(updateFleet, 5000);
        updateFleet(); 

        // Fix Map Size Bug
        window.onload = () => { setTimeout(() => { map.invalidateSize(); }, 500); };
    </script>
</body>
</html>