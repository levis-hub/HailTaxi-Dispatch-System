<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Customer') {
    header("Location: login.html");
    exit();
}

$customer_id = $_SESSION['user_id'];

// --- Check for active/completed trips ---
// UPDATED: Changed license_number to plate_number to match your DB screenshot
$check_sql = "SELECT t.*, u.fullname as driver_name, u.phone_number as driver_phone, d.plate_number
              FROM trips t 
              LEFT JOIN users u ON t.driver_id = u.user_id 
              LEFT JOIN drivers d ON t.driver_id = d.driver_id
              WHERE t.customer_id = '$customer_id' 
              AND t.trip_status IN ('Pending', 'In-Progress', 'Arrived') 
              ORDER BY t.trip_id DESC LIMIT 1";

$active_trip_res = $conn->query($check_sql);
$has_active_trip = ($active_trip_res->num_rows > 0);
$active_trip = $has_active_trip ? $active_trip_res->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Get a Ride | Hail Taxi</title>
    <link rel="stylesheet" href="customer_style.css">
    <link rel="stylesheet" href="booking_style.css">
    <link rel="stylesheet" href="payment_style.css"> 
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .search-results-container {
            position: absolute; background: #ffffff; width: 100%; max-height: 250px;
            overflow-y: auto; z-index: 2000; border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2); margin-top: 5px; color: #333;
        }
        .result-item {
            padding: 12px 15px; cursor: pointer; border-bottom: 1px solid #f0f0f0;
            display: flex; align-items: center; font-size: 14px;
        }
        .result-item i { margin-right: 10px; color: #f1c40f; }
        .result-item:hover { background: #f9f9f9; }
        .route-input-group { position: relative; }

        .active-trip-card {
            background: #00162d; border: 2px solid #f1c40f; padding: 20px;
            border-radius: 12px; color: white; text-align: center;
        }
        .status-badge {
            background: #f1c40f; color: black; padding: 5px 15px;
            border-radius: 20px; font-weight: bold; display: inline-block; margin-bottom: 15px;
        }
        .driver-info { margin-top: 20px; border-top: 1px solid #333; padding-top: 15px; }
        
        .cancel-btn {
            background: #c0392b; color: white; border: none; padding: 12px;
            border-radius: 8px; width: 100%; margin-top: 20px; cursor: pointer;
            font-weight: bold; transition: background 0.3s;
        }
        .cancel-btn:hover { background: #a93226; }
    </style>
</head>
<body class="light-theme"> 
    <nav class="navbar">
        <div class="logo" onclick="location.href='customer_home.php'" style="cursor:pointer">HAIL<span>TAXI</span></div>
        <div class="nav-right">
             <button id="theme-toggle" class="theme-btn"><i class="fas fa-moon"></i></button>
             <button onclick="location.href='customer_home.php'" class="theme-btn"><i class="fas fa-home"></i></button>
        </div>
    </nav>

    <div class="booking-wrapper">
        <aside class="side-panel">
            <div class="booking-form">
                
                <?php if ($has_active_trip): ?>
                    <?php if ($active_trip['trip_status'] === 'Arrived'): ?>
                        <div class="completion-card">
                            <div class="confetti-icon"><i class="fas fa-check-circle"></i></div>
                            <h2>Arrived!</h2>
                            <p>Thank you for riding with Hail Taxi.</p>
                            
                            <div class="fare-breakdown">
                                <span>Total Fare</span>
                                <span class="price">KES <?php echo number_format($active_trip['fare_amount'], 2); ?></span>
                            </div>

                            <div class="rating-section">
                                <p>Rate <b><?php echo htmlspecialchars($active_trip['driver_name']); ?></b></p>
                                <div class="stars" id="star-rating">
                                    <i class="far fa-star" data-value="1"></i>
                                    <i class="far fa-star" data-value="2"></i>
                                    <i class="far fa-star" data-value="3"></i>
                                    <i class="far fa-star" data-value="4"></i>
                                    <i class="far fa-star" data-value="5"></i>
                                </div>
                                <input type="hidden" id="rating_value" value="0">
                            </div>

                            <button onclick="submitFinalRating(<?php echo $active_trip['trip_id']; ?>)" class="pay-btn">
                                PROCEED TO PAY (M-PESA)
                            </button>
                        </div>

                    <?php else: ?>
                        <div class="active-trip-card">
                            <div class="status-badge"><?php echo strtoupper($active_trip['trip_status']); ?></div>
                            <h2>Trip in Progress</h2>
                            <p>To: <b><?php echo htmlspecialchars($active_trip['destination']); ?></b></p>
                            
                            <div class="driver-info">
                                <i class="fas fa-car" style="font-size: 2em; color: #f1c40f; margin-bottom:10px;"></i>
                                <h4><?php echo htmlspecialchars($active_trip['driver_name'] ?? 'Finding Driver...'); ?></h4>
                                <p><b>Plate:</b> <?php echo htmlspecialchars($active_trip['plate_number'] ?? 'KCD 777R'); ?></p>
                                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($active_trip['driver_phone'] ?? 'N/A'); ?></p>
                            </div>
                            
                            <button class="cancel-btn" onclick="cancelTrip(<?php echo $active_trip['trip_id']; ?>)">
                                CANCEL RIDE
                            </button>
                            <p style="color: #f1c40f; margin-top: 15px;"><i class="fas fa-spinner fa-spin"></i> Live tracking active...</p>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <h2>Get a ride</h2>
                    <form action="save_trip.php" method="POST">
                        <input type="hidden" name="pickup_coords" id="pickup_coords">
                        <input type="hidden" name="dest_coords" id="dest_coords">
                        <input type="hidden" name="fare_amount" id="fare_input">

                        <div class="route-input-group">
                            <label>Pickup location</label>
                            <i class="fas fa-dot-circle"></i>
                            <input type="text" name="pickup" id="pickup_input" placeholder="Locating you..." required>
                        </div>

                        <div class="route-input-group">
                            <label>Dropoff location</label>
                            <i class="fas fa-map-marker-alt"></i>
                            <input type="text" name="destination" id="dest_input" placeholder="Search (e.g. Rainbow Hotel)" autocomplete="off" required>
                            <div id="search_results" class="search-results-container"></div>
                        </div>

                        <div class="fare-summary">
                            <p style="margin:0; opacity:0.7;">Estimated Fare</p>
                            <h3 id="fare_display">KES 0.00</h3>
                        </div>

                        <button type="submit" class="card" style="width:100%; background:var(--primary); color:#000b1a; font-weight:800; border:none; padding:18px; margin-top:20px; cursor:pointer;">
                            SEARCH FOR DRIVER
                        </button>
                    </form>
                <?php endif; ?>

            </div>
        </aside>

        <div id="map"></div>
    </div>

 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
 <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    // --- STAR RATING LOGIC ---
    document.querySelectorAll('#star-rating i').forEach(star => {
        star.addEventListener('click', function() {
            let val = this.getAttribute('data-value');
            document.getElementById('rating_value').value = val;
            document.querySelectorAll('#star-rating i').forEach(s => {
                s.classList.replace('fas', 'far');
                if(s.getAttribute('data-value') <= val) s.classList.replace('far', 'fas');
            });
        });
    });

   function submitFinalRating(tripId) {
    const rating = document.getElementById('rating_value').value;
    if(rating == 0) { alert("Please select a rating before paying."); return; }
    const payBtn = document.querySelector('.pay-btn');
    payBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Initializing M-Pesa...';
    payBtn.style.background = "#95a5a6";
    payBtn.disabled = true;
    window.location.href = `process_payment.php?trip_id=${tripId}&rating=${rating}`;
}
    
    // --- CANCEL LOGIC ---
    function cancelTrip(tripId) {
        if(confirm("Cancel this ride?")) {
            fetch(`cancel_trip.php?trip_id=${tripId}`)
                .then(res => res.text())
                .then(data => {
                    if(data.trim() === "Success") {
                        window.location.href = "book_ride.php?cancelled=true";
                    }
                });
        }
    }

    // --- POLLING ---
    <?php if ($has_active_trip): ?>
    let currentStatus = "<?php echo $active_trip['trip_status']; ?>";
    setInterval(function() {
        if(currentStatus !== 'Completed') {
            fetch('check_trip_status.php')
                .then(response => response.json())
                .then(data => {
                    if (data.trip_status !== currentStatus) location.reload();
                });
        }
    }, 5000); 
    <?php endif; ?>

    // --- DRIVER TRACKING ---
    var driverMarker;
    const carIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/3202/3202926.png',
        iconSize: [35, 35],
        iconAnchor: [17, 17]
    });

    function trackDriver() {
        <?php if ($has_active_trip && $active_trip['trip_status'] === 'In-Progress'): ?>
        fetch(`get_driver_location.php?driver_id=<?php echo $active_trip['driver_id']; ?>`)
            .then(res => res.json())
            .then(data => {
                if (data.lat && data.lng) {
                    const pos = [data.lat, data.lng];
                    if (driverMarker) driverMarker.setLatLng(pos);
                    else driverMarker = L.marker(pos, {icon: carIcon}).addTo(map).bindPopup("Your Driver");
                }
            });
        <?php endif; ?>
    }

    if (document.querySelector('.active-trip-card')) {
        setInterval(trackDriver, 4000);
    }

    // --- MAP LOGIC ---
    const themeBtn = document.getElementById('theme-toggle');
    themeBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-theme');
        const isDark = document.body.classList.contains('dark-theme');
        themeBtn.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
    });

    var map = L.map('map').setView([-1.286389, 36.817223], 13);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);

    var pickupMarker, destMarker, routingControl;

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(p => {
            const latlng = { lat: p.coords.latitude, lng: p.coords.longitude };
            map.setView([latlng.lat, latlng.lng], 15);
            setPickup(latlng, "Locating your spot...");
        }, err => {
            document.getElementById('pickup_input').value = "Location access denied";
        });
    }

    // UPDATED: Logic to ensure address is fetched before label settles
    function setPickup(latlng, label) {
        if (pickupMarker) map.removeLayer(pickupMarker);
        document.getElementById('pickup_input').value = label; 
        pickupMarker = L.marker(latlng).addTo(map).bindPopup("Pickup").openPopup();
        document.getElementById('pickup_coords').value = latlng.lat + "," + latlng.lng;
        reverseGeocode(latlng, 'pickup_input');
    }

    const destInput = document.getElementById('dest_input');
    const resultsContainer = document.getElementById('search_results');

    if(destInput) {
        destInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length < 3) { resultsContainer.innerHTML = ''; return; }
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}&countrycodes=ke&limit=5`)
                .then(res => res.json())
                .then(data => {
                    resultsContainer.innerHTML = '';
                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'result-item';
                        div.innerHTML = `<i class="fas fa-map-marker-alt"></i> ${item.display_name}`;
                        div.onclick = () => {
                            setDestination({ lat: parseFloat(item.lat), lng: parseFloat(item.lon) }, item.display_name);
                            resultsContainer.innerHTML = '';
                        };
                        resultsContainer.appendChild(div);
                    });
                });
        });
    }

    function setDestination(latlng, name) {
        if (destMarker) map.removeLayer(destMarker);
        destMarker = L.marker(latlng).addTo(map).bindPopup("Destination").openPopup();
        document.getElementById('dest_input').value = name;
        document.getElementById('dest_coords').value = latlng.lat + "," + latlng.lng;

        if (routingControl) map.removeControl(routingControl);
        routingControl = L.Routing.control({
            waypoints: [pickupMarker.getLatLng(), L.latLng(latlng.lat, latlng.lng)],
            show: false, createMarker: () => null
        }).on('routesfound', function(e) {
            var distance = e.routes[0].summary.totalDistance / 1000;
            var fare = (distance * 50).toFixed(2);
            document.getElementById('fare_display').innerText = "KES " + fare;
            document.getElementById('fare_input').value = fare;
        }).addTo(map);
    }

    // UPDATED: Smarter fallback for slow internet connections
    function reverseGeocode(latlng, inputId) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latlng.lat}&lon=${latlng.lng}`)
            .then(res => res.json())
            .then(data => {
                const addr = data.address;
                const roadName = data.name || addr.road || addr.suburb || addr.neighbourhood || addr.city || "Nairobi Area";
                document.getElementById(inputId).value = roadName;
            })
            .catch(() => {
                // If the internet is really slow, just show the lat/long so the field isn't empty
                document.getElementById(inputId).value = latlng.lat.toFixed(4) + ", " + latlng.lng.toFixed(4);
            });
    }

    map.on('click', (e) => {
        if (pickupMarker && !document.querySelector('.active-trip-card')) setDestination(e.latlng, "Custom Point");
    });
</script>
</body>
</html>