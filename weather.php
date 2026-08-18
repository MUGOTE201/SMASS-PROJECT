<?php
$page_title = "Weather Data";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

// Viewers and Farmers can only view
if (!$can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    echo '<div class="alert alert-danger">You do not have permission to modify data!</div>';
}

if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_weather'])) {
    $temperature = $_POST['temperature'];
    $humidity = $_POST['humidity'];
    $rainfall = $_POST['rainfall'];
    $forecast_date = $_POST['forecast_date'];
    $wind = $_POST['wind'];
    
    $error = '';
    
    if ($temperature < -50 || $temperature > 60) {
        $error = "Temperature must be between -50°C and 60°C!";
    }
    elseif ($rainfall < 0) {
        $error = "Rainfall cannot be negative!";
    }
    elseif ($wind < 0) {
        $error = "Wind speed cannot be negative!";
    }
    else {
        $check = mysqli_query($conn, "SELECT * FROM weather_data WHERE forecast_date='$forecast_date'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Weather data for this date already exists!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO weather_data (Temperature, humidity, rainfall, forecast_date, wind) VALUES ('$temperature', '$humidity', '$rainfall', '$forecast_date', '$wind')");
        echo '<div class="alert alert-success alert-dismissible fade show">Weather added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
    
    if (isset($_POST['edit_weather'])) {
        $weather_id = $_POST['weather_id'];
        $temperature = $_POST['temperature'];
        $humidity = $_POST['humidity'];
        $rainfall = $_POST['rainfall'];
        $forecast_date = $_POST['forecast_date'];
        $wind = $_POST['wind'];
        
        mysqli_query($conn, "UPDATE weather_data SET Temperature='$temperature', humidity='$humidity', rainfall='$rainfall', forecast_date='$forecast_date', wind='$wind' WHERE weather_id='$weather_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Weather updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    
    if (isset($_POST['delete_weather'])) {
        $weather_id = $_POST['weather_id'];
        mysqli_query($conn, "DELETE FROM weather_data WHERE weather_id='$weather_id'");
        echo '<div class="alert alert-danger alert-dismissible fade show">Weather deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

$weather_data = mysqli_query($conn, "SELECT * FROM weather_data ORDER BY weather_id DESC");
?>

<?php if($can_view_only): ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> View-only mode. You cannot modify data.</div>
<?php endif; ?>

<?php if($can_manage): ?>
<!-- Edit Modals -->
<?php 
mysqli_data_seek($weather_data, 0);
while($weather_modal = mysqli_fetch_assoc($weather_data)): 
?>
<div class="modal fade" id="editWeather<?php echo $weather_modal['weather_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Weather #<?php echo $weather_modal['weather_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="weather_id" value="<?php echo $weather_modal['weather_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Temperature (°C)</label>
                        <input type="number" name="temperature" class="form-control" step="0.1" value="<?php echo $weather_modal['Temperature']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Humidity (%)</label>
                        <input type="text" name="humidity" class="form-control" value="<?php echo $weather_modal['humidity']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rainfall (mm)</label>
                        <input type="number" name="rainfall" class="form-control" step="0.1" value="<?php echo $weather_modal['rainfall']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Wind (km/h)</label>
                        <input type="number" name="wind" class="form-control" step="0.1" value="<?php echo $weather_modal['wind']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Forecast Date</label>
                        <input type="date" name="forecast_date" class="form-control" value="<?php echo $weather_modal['forecast_date']; ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_weather" class="btn btn-warning">Update Weather</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Add Weather Data</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Temperature (°C)</label>
                        <input type="number" name="temperature" class="form-control" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Humidity (%)</label>
                        <input type="text" name="humidity" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rainfall (mm)</label>
                        <input type="number" name="rainfall" class="form-control" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Wind (km/h)</label>
                        <input type="number" name="wind" class="form-control" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Forecast Date</label>
                        <input type="date" name="forecast_date" class="form-control" required>
                    </div>
                    <button type="submit" name="add_weather" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Weather
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Weather Records</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Temp</th><th>Humidity</th><th>Rainfall</th><th>Wind</th><th>Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($weather_data, 0);
                            while($weather = mysqli_fetch_assoc($weather_data)): 
                            ?>
                            <tr>
                                <td><?php echo $weather['weather_id']; ?></td>
                                <td><?php echo $weather['Temperature']; ?>°C</td>
                                <td><?php echo $weather['humidity']; ?>%</td>
                                <td><?php echo $weather['rainfall']; ?> mm</td>
                                <td><?php echo $weather['wind']; ?> km/h</td>
                                <td><?php echo $weather['forecast_date']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editWeather<?php echo $weather['weather_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this record?');">
                                        <input type="hidden" name="weather_id" value="<?php echo $weather['weather_id']; ?>">
                                        <button type="submit" name="delete_weather" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- View Only -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Weather Records (View Only)</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Temp</th><th>Humidity</th><th>Rainfall</th><th>Wind</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($weather_data, 0);
                            while($weather = mysqli_fetch_assoc($weather_data)): 
                            ?>
                            <tr>
                                <td><?php echo $weather['weather_id']; ?></td>
                                <td><?php echo $weather['Temperature']; ?>°C</td>
                                <td><?php echo $weather['humidity']; ?>%</td>
                                <td><?php echo $weather['rainfall']; ?> mm</td>
                                <td><?php echo $weather['wind']; ?> km/h</td>
                                <td><?php echo $weather['forecast_date']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>