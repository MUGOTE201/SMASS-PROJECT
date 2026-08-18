<?php
$page_title = "Dashboard";
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$user = getCurrentUser();

// Get counts safely
$farmer_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM farmer");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $farmer_count = $row['count'];
}

$land_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM land");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $land_count = $row['count'];
}

$sensor_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM sensor_data");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $sensor_count = $row['count'];
}

$crop_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM crop");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $crop_count = $row['count'];
}

$alert_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM alert");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $alert_count = $row['count'];
}

// Get latest weather
$latest_weather = null;
$result = mysqli_query($conn, "SELECT * FROM weather_data ORDER BY weather_id DESC LIMIT 1");
if ($result && mysqli_num_rows($result) > 0) {
    $latest_weather = mysqli_fetch_assoc($result);
}

// Get recent alerts
$recent_alerts = mysqli_query($conn, "SELECT * FROM alert ORDER BY alert_id DESC LIMIT 5");

// Get recent sensors
$recent_sensors = mysqli_query($conn, "SELECT s.*, l.Land_location FROM sensor_data s LEFT JOIN land l ON s.land_id = l.Land_id ORDER BY s.sensor_id DESC LIMIT 5");
?>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #2d6a4f, #40916c);">
            <i class="bi bi-people" style="font-size: 2rem;"></i>
            <h3><?php echo $farmer_count; ?></h3>
            <p class="mb-0">Farmers</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #1b4332, #2d6a4f);">
            <i class="bi bi-map" style="font-size: 2rem;"></i>
            <h3><?php echo $land_count; ?></h3>
            <p class="mb-0">Lands</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #40916c, #52b788);">
            <i class="bi bi-cpu" style="font-size: 2rem;"></i>
            <h3><?php echo $sensor_count; ?></h3>
            <p class="mb-0">Sensors</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #52b788, #74c69d);">
            <i class="bi bi-flower1" style="font-size: 2rem;"></i>
            <h3><?php echo $crop_count; ?></h3>
            <p class="mb-0">Crops</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #74c69d, #95d5b2);">
            <i class="bi bi-bell" style="font-size: 2rem;"></i>
            <h3><?php echo $alert_count; ?></h3>
            <p class="mb-0">Alerts</p>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card" style="background: linear-gradient(135deg, #95d5b2, #b7e4c7);">
            <i class="bi bi-droplet-fill" style="font-size: 2rem;"></i>
            <h3><?php echo $farmer_count; ?></h3>
            <p class="mb-0">Active</p>
        </div>
    </div>
</div>


<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Crops by Type</div>
            <div class="card-body">
                <canvas id="cropChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-graph-up"></i> Weather Trends</div>
            <div class="card-body">
                <canvas id="weatherChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Weather Card -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5><i class="bi bi-cloud-sun"></i> Current Weather</h5>
                <?php if($latest_weather): ?>
                    <h1 style="font-size: 3rem; color: #ffa500;"><?php echo $latest_weather['Temperature']; ?>°C</h1>
                    <div class="row mt-3">
                        <div class="col-6"><small>Humidity</small><br><strong><?php echo $latest_weather['humidity']; ?>%</strong></div>
                        <div class="col-6"><small>Rainfall</small><br><strong><?php echo $latest_weather['rainfall']; ?> mm</strong></div>
                        <div class="col-6 mt-2"><small>Wind</small><br><strong><?php echo $latest_weather['wind']; ?> km/h</strong></div>
                        <div class="col-6 mt-2"><small>Date</small><br><strong><?php echo $latest_weather['forecast_date']; ?></strong></div>
                    </div>
                <?php else: ?>
                    <p class="text-muted py-3">No weather data</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sensor Readings -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5><i class="bi bi-cpu"></i> Recent Sensor Readings</h5>
                <?php if($recent_sensors && mysqli_num_rows($recent_sensors) > 0): ?>
                    <table class="table table-sm">
                        <thead><tr><th>Sensor</th><th>Value</th></tr></thead>
                        <tbody>
                            <?php while($sensor = mysqli_fetch_assoc($recent_sensors)): ?>
                            <tr>
                                <td><?php echo $sensor['sensor_name']; ?></td>
                                <td><strong><?php echo $sensor['sensor_readings']; ?></strong></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted py-3">No sensor data</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Alerts -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5><i class="bi bi-bell"></i> Recent Alerts</h5>
                <?php if($recent_alerts && mysqli_num_rows($recent_alerts) > 0): ?>
                    <?php while($alert = mysqli_fetch_assoc($recent_alerts)): ?>
                        <div class="alert alert-warning py-2 mb-2">
                            <strong><?php echo $alert['alert_type']; ?></strong>
                            <br><small>Land ID: <?php echo $alert['Land_id']; ?></small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted py-3">No alerts</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Crop Pie Chart
var cropCtx = document.getElementById('cropChart').getContext('2d');
new Chart(cropCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($cropLabels); ?>,
        datasets: [{
            data: <?php echo json_encode($cropData); ?>,
            backgroundColor: ['#2d6a4f','#52b788','#95d5b2','#40916c','#74c69d','#1b4332','#a3d9b1','#d8f3dc','#b7e4c7','#081c15']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Weather Line Chart
var weatherCtx = document.getElementById('weatherChart').getContext('2d');
new Chart(weatherCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($weatherLabels); ?>,
        datasets: [{
            label: 'Temperature (°C)',
            data: <?php echo json_encode($weatherTemp); ?>,
            borderColor: '#ff6b6b',
            backgroundColor: 'rgba(255,107,107,0.1)',
            tension: 0.4
        }, {
            label: 'Rainfall (mm)',
            data: <?php echo json_encode($weatherRain); ?>,
            borderColor: '#4ecdc4',
            backgroundColor: 'rgba(78,205,196,0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } }
    }
});
</script>

<?php include 'includes/footer.php'; ?>