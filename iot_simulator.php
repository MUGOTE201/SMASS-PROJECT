<?php
$page_title = "IoT Simulator";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

// Only admin can access
if ($user['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Generate random sensor data on button click
if (isset($_POST['generate_data'])) {
    // Generate soil data
    $moisture = rand(20, 80) . '%';
    $ec = number_format(rand(0, 200) / 100, 2);
    $temp = rand(15, 35) + (rand(0, 9) / 10);
    $time = date('Y-m-d H:i:s');
    
    $soil_id = rand(1, 10);
    mysqli_query($conn, "INSERT INTO soil (soil_id, Moisture_Level, EC_level, Time_Stamp, Temperature) 
                         VALUES ('$soil_id', '$moisture', '$ec', '$time', '$temp')");
    
    // Generate weather data
    $weather_temp = rand(20, 38) + (rand(0, 9) / 10);
    $humidity = rand(30, 90) . '%';
    $rainfall = rand(0, 50) + (rand(0, 9) / 10);
    $wind = rand(0, 30) + (rand(0, 9) / 10);
    $forecast = date('Y-m-d');
    
    mysqli_query($conn, "INSERT INTO weather_data (Temperature, humidity, rainfall, forecast_date, wind) 
                         VALUES ('$weather_temp', '$humidity', '$rainfall', '$forecast', '$wind')");
    
    // Generate sensor reading
    $sensor_names = array('Temperature Sensor', 'Humidity Sensor', 'Light Sensor', 'pH Sensor', 'NPK Sensor');
    $sensor_name = $sensor_names[array_rand($sensor_names)];
    $reading = rand(0, 100);
    $land_id = rand(1, 5);
    
    mysqli_query($conn, "INSERT INTO sensor_data (sensor_name, sensor_readings, land_id) 
                         VALUES ('$sensor_name', '$reading', '$land_id')");
    
    // Generate irrigation data
    $pump_status = rand(0, 1) ? 'ON' : 'OFF';
    $water_vol = rand(10, 100) . 'L';
    mysqli_query($conn, "INSERT INTO irrigation_data (pump_status, water_volume, time_stamp, Land_id) 
                         VALUES ('$pump_status', '$water_vol', '$time', '$land_id')");
    
    // Check thresholds and create alert if needed
    if ($weather_temp > 35) {
        mysqli_query($conn, "INSERT INTO alert (alert_type, Land_id) 
                             VALUES ('High Temperature Alert: {$weather_temp}°C', '$land_id')");
    }
    if (intval($moisture) < 30) {
        mysqli_query($conn, "INSERT INTO alert (alert_type, Land_id) 
                             VALUES ('Low Soil Moisture Alert: {$moisture}', '$land_id')");
    }
    
    echo '<div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> IoT data generated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
}

// Get last 10 generated records
$recent_soil = mysqli_query($conn, "SELECT * FROM soil ORDER BY soil_id DESC LIMIT 10");
$recent_weather = mysqli_query($conn, "SELECT * FROM weather_data ORDER BY weather_id DESC LIMIT 5");
$recent_sensors = mysqli_query($conn, "SELECT * FROM sensor_data ORDER BY sensor_id DESC LIMIT 5");
$recent_alerts = mysqli_query($conn, "SELECT * FROM alert ORDER BY alert_id DESC LIMIT 5");
?>

<div class="container-fluid">
    <div class="alert alert-info">
        <h4><i class="bi bi-robot"></i> IoT Data Simulator</h4>
        <p>This page simulates real IoT sensor data. Click the button below to generate random sensor readings.</p>
    </div>
    
    <!-- Generate Button -->
    <div class="text-center mb-4">
        <form method="POST">
            <button type="submit" name="generate_data" class="btn btn-success btn-lg">
                <i class="bi bi-cpu"></i> Generate IoT Data
            </button>
        </form>
    </div>
    
    <div class="row">
        <!-- Latest Soil Data -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5><i class="bi bi-droplet"></i> Recent Soil Readings</h5>
                    <?php if($recent_soil && mysqli_num_rows($recent_soil) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>ID</th><th>Time</th><th>Moisture</th><th>Temp</th><th>EC</th></tr>
                            </thead>
                            <tbody>
                                <?php while($s = mysqli_fetch_assoc($recent_soil)): ?>
                                <tr>
                                    <td><?php echo $s['soil_id']; ?></td>
                                    <td><?php echo $s['Time_Stamp']; ?></td>
                                    <td><?php echo $s['Moisture_Level']; ?></td>
                                    <td><?php echo $s['Temperature']; ?>°C</td>
                                    <td><?php echo $s['EC_level']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No soil data yet. Click generate!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Latest Weather -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5><i class="bi bi-cloud-sun"></i> Recent Weather</h5>
                    <?php if($recent_weather && mysqli_num_rows($recent_weather) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>ID</th><th>Date</th><th>Temp</th><th>Humidity</th><th>Rain</th><th>Wind</th></tr>
                            </thead>
                            <tbody>
                                <?php while($w = mysqli_fetch_assoc($recent_weather)): ?>
                                <tr>
                                    <td><?php echo $w['weather_id']; ?></td>
                                    <td><?php echo $w['forecast_date']; ?></td>
                                    <td><?php echo $w['Temperature']; ?>°C</td>
                                    <td><?php echo $w['humidity']; ?>%</td>
                                    <td><?php echo $w['rainfall']; ?>mm</td>
                                    <td><?php echo $w['wind']; ?>km/h</td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No weather data yet. Click generate!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Latest Sensors -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5><i class="bi bi-cpu"></i> Recent Sensor Readings</h5>
                    <?php if($recent_sensors && mysqli_num_rows($recent_sensors) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>ID</th><th>Sensor</th><th>Reading</th><th>Land</th></tr>
                            </thead>
                            <tbody>
                                <?php while($sen = mysqli_fetch_assoc($recent_sensors)): 
                                    $land_display = isset($sen['land_id']) ? 'Land #'.$sen['land_id'] : 'N/A';
                                ?>
                                <tr>
                                    <td><?php echo $sen['sensor_id']; ?></td>
                                    <td><?php echo $sen['sensor_name']; ?></td>
                                    <td><?php echo $sen['sensor_readings']; ?></td>
                                    <td><?php echo $land_display; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No sensor data yet. Click generate!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Latest Alerts -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5><i class="bi bi-bell"></i> Recent Alerts</h5>
                    <?php if($recent_alerts && mysqli_num_rows($recent_alerts) > 0): ?>
                    <div class="list-group">
                        <?php while($al = mysqli_fetch_assoc($recent_alerts)): 
                            $land_display = isset($al['Land_id']) ? 'Land #'.$al['Land_id'] : 'N/A';
                        ?>
                            <div class="list-group-item">
                                <span class="badge bg-warning text-dark">Alert</span>
                                <?php echo $al['alert_type']; ?>
                                <small class="text-muted float-end"><?php echo $land_display; ?></small>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                        <p class="text-muted">No alerts yet. Click generate!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>