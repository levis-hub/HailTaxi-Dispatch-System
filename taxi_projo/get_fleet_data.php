<?php
require_once 'db.php';

// Initialize the data structure
$data = ['drivers' => [], 'trips' => [], 'alerts' => []];

// 1. Get Online Drivers only (Status must be 'Active')
$d_res = $conn->query("SELECT user_id, fullname, 
                      (SELECT COUNT(*) FROM trips WHERE driver_id = users.user_id AND trip_status = 'In-Progress') as busy 
                      FROM users 
                      WHERE user_role = 'Driver' AND status = 'Active'");

if ($d_res) {
    while($r = $d_res->fetch_assoc()) {
        $data['drivers'][] = [
            'name' => $r['fullname'],
            'is_busy' => $r['busy'],
            // Adding more 'Jitter' so icons don't stack in the same room
            'lat' => -1.148 + (mt_rand(-100, 100) / 40000), 
            'lng' => 36.961 + (mt_rand(-100, 100) / 40000)
        ];
    }
}

// 2. Get Active/Pending Trips (Clients)
$t_res = $conn->query("SELECT t.pickup_coords, u.fullname 
                       FROM trips t 
                       JOIN users u ON t.customer_id = u.user_id 
                       WHERE t.trip_status IN ('Pending', 'In-Progress')");

if ($t_res) {
    while($r = $t_res->fetch_assoc()) {
        $coords = explode(',', $r['pickup_coords']);
        if(count($coords) == 2) {
            $data['trips'][] = [
                'name' => $r['fullname'], 
                'lat' => (float)trim($coords[0]), 
                'lng' => (float)trim($coords[1])
            ];
        }
    }
}

// 3. Get Unresolved Emergency Alerts
$a_res = $conn->query("SELECT * FROM emergency_alerts WHERE status = 'Unresolved'");
if ($a_res) {
    while($r = $a_res->fetch_assoc()) { 
        $data['alerts'][] = $r; 
    }
}

// Set header for JSON output
header('Content-Type: application/json');
echo json_encode($data);