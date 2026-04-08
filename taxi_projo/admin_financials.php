<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.html");
    exit();
}

// --- 1. DATA AGGREGATION ---
$paid_sql = "SELECT SUM(fare_amount) AS total, COUNT(trip_id) as count FROM trips WHERE trip_status IN ('Completed', 'Paid')";
$paid_data = $conn->query($paid_sql)->fetch_assoc();
$total_paid = $paid_data['total'] ?? 0;
$paid_count = $paid_data['count'] ?? 0;

$pending_sql = "SELECT SUM(fare_amount) AS total, COUNT(trip_id) as count FROM trips WHERE trip_status = 'Pending'";
$pending_data = $conn->query($pending_sql)->fetch_assoc();
$total_pending = $pending_data['total'] ?? 0;
$pending_count = $pending_data['count'] ?? 0;

$total_combined = $total_paid + $total_pending;
$avg_fare = ($paid_count > 0) ? ($total_paid / $paid_count) : 0;

// --- 2. ESTIMATED EXPENSES LOGIC ---
$expense_rate = 0.30; 
$est_expenses = $total_combined * $expense_rate;
$net_profit = $total_combined - $est_expenses;

// --- 3. DATA FOR CHARTS ---
$monthly_sql = "SELECT MONTH(trip_date) as month, SUM(fare_amount) as total 
                FROM trips 
                WHERE YEAR(trip_date) = YEAR(CURDATE()) AND trip_status IN ('Completed', 'Paid')
                GROUP BY MONTH(trip_date) 
                ORDER BY month ASC";
$monthly_res = $conn->query($monthly_sql);

$months_array = array_fill(1, 12, 0); 
while($m = $monthly_res->fetch_assoc()) {
    $months_array[$m['month']] = (float)$m['total'];
}
$chart_revenue_data = implode(',', $months_array);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Intelligence | Hail Taxi HQ</title>
    <link rel="stylesheet" href="admin_drivers.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- SLICK GLOWING BACK BUTTON --- */
        .btn-back-hq {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05); /* Transparent Glass Look */
            color: #fff;
            border: 1px solid rgba(0, 229, 255, 0.3); /* Cyan Border */
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            cursor: pointer;
        }

        .btn-back-hq:hover {
            background: rgba(0, 229, 255, 0.1);
            border-color: #00e5ff;
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.4); /* The Glow Effect */
            transform: translateX(-5px);
        }

        /* Modern Asymmetric Layout */
        .dashboard-wrapper {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 25px;
            margin-top: 10px;
        }

        .side-pillar { display: flex; flex-direction: column; gap: 20px; }
        .main-hub { display: flex; flex-direction: column; gap: 25px; }

        .stat-stack {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .panel { background: #1a1a1a; padding: 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.03); }
        
        .stat-card {
            background: #1a1a1a;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .stat-card .value { font-size: 1.4rem; font-weight: 800; margin: 5px 0; color: #fff; }
        .stat-card h3 { font-size: 0.7rem; text-transform: uppercase; color: #888; margin: 0; }
        .expense-text { color: #e74c3c !important; }
        .profit-text { color: #2ecc71 !important; }

        .btn-report { background: #f1c40f; color: #000; border: none; padding: 12px 25px; border-radius: 30px; font-weight: 800; cursor: pointer; }

        @media (max-width: 1000px) {
            .dashboard-wrapper { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="dark-theme" style="padding: 40px;">

    <a href="admin_dashboard.php" class="btn-back-hq no-print">
        <i class="fas fa-arrow-left"></i> BACK TO HQ
    </a>

    <header class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="margin:0; border-left: 4px solid #f1c40f; padding-left: 15px;">Financial Intelligence</h1>
            <p style="opacity: 0.5; padding-left: 20px;">Strategic Revenue & Audit Control</p>
        </div>
        <button onclick="window.print()" class="btn-report"><i class="fas fa-print"></i> PRINT AUDIT</button>
    </header>

    <div class="dashboard-wrapper">
        
        <aside class="side-pillar">
            <div class="panel" style="text-align:center;">
                <h3 style="margin-bottom: 20px;">Net Margin</h3>
                <canvas id="profitDoughnut" height="250"></canvas>
                <div style="margin-top: 20px;">
                    <h2 class="profit-text" style="margin:0;">KES <?php echo number_format($net_profit, 0); ?></h2>
                    <small style="opacity:0.5;">Estimated Liquidity</small>
                </div>
            </div>
            
            <div class="stat-card" style="border-left: 5px solid #f1c40f;">
                <h3>Avg. Ticket Value</h3>
                <div class="value">KES <?php echo number_format($avg_fare, 0); ?></div>
            </div>
        </aside>

        <div class="main-hub">
            <div class="stat-stack">
                <div class="stat-card">
                    <h3>Gross Revenue</h3>
                    <div class="value">KES <?php echo number_format($total_combined, 2); ?></div>
                    <small style="color:#2ecc71">Inflow Audit</small>
                </div>
                <div class="stat-card">
                    <h3>Operational Costs</h3>
                    <div class="value expense-text">- KES <?php echo number_format($est_expenses, 2); ?></div>
                    <small style="opacity:0.5;">30% Flat Rate</small>
                </div>
            </div>

            <div class="panel">
                <h3 style="margin-top:0; color:#00e5ff;">Revenue Momentum (Line Graph)</h3>
                <canvas id="revenueChart" height="110"></canvas>
            </div>
        </div>

    </div>

    <div class="panel" style="margin-top: 25px;">
        <h3>Recent Audit Logs</h3>
        <table style="width:100%; border-collapse: collapse; margin-top: 15px; text-align: left;">
            <tr style="border-bottom: 1px solid #333; opacity: 0.6; font-size: 0.8rem;">
                <th style="padding: 10px;">TRIP ID</th>
                <th>GROSS FARE</th>
                <th>EXPENSES</th>
                <th>NET PROFIT</th>
            </tr>
            <?php 
            $list_sql = "SELECT trip_id, fare_amount, trip_status, trip_date FROM trips ORDER BY trip_date DESC LIMIT 5";
            $list_result = $conn->query($list_sql);
            while($row = $list_result->fetch_assoc()): 
                $trip_exp = $row['fare_amount'] * 0.30;
                $trip_net = $row['fare_amount'] - $trip_exp;
            ?>
            <tr style="border-bottom: 1px solid #222;">
                <td style="padding: 15px;">#<?php echo $row['trip_id']; ?></td>
                <td>KES <?php echo number_format($row['fare_amount'], 2); ?></td>
                <td class="expense-text">-<?php echo number_format($trip_exp, 2); ?></td>
                <td class="profit-text">+<?php echo number_format($trip_net, 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Line Chart
        const revCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    data: [<?php echo $chart_revenue_data; ?>],
                    borderColor: '#00e5ff',
                    backgroundColor: 'rgba(0, 229, 255, 0.05)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });

        // Doughnut Chart
        const profitCtx = document.getElementById('profitDoughnut').getContext('2d');
        new Chart(profitCtx, {
            type: 'doughnut',
            data: {
                labels: ['Profit', 'Expenses'],
                datasets: [{
                    data: [<?php echo $net_profit; ?>, <?php echo $est_expenses; ?>],
                    backgroundColor: ['#2ecc71', '#e74c3c'],
                    borderWidth: 0
                }]
            },
            options: { cutout: '80%', plugins: { legend: { position: 'bottom' } } }
        });
    </script>
</body>
</html>