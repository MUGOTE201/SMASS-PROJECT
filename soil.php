<?php
$page_title = "Soil Data";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

if (!$can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    echo '<div class="alert alert-danger">You do not have permission to modify data!</div>';
}

if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_soil'])) {
    $moisture_level = $_POST['moisture_level'];
    $ec_level = $_POST['ec_level'];
    $time_stamp = $_POST['time_stamp'];
    $temperature = $_POST['temperature'];
    
    $error = '';
    
    if (empty($moisture_level)) {
        $error = "Moisture level is required!";
    }
    elseif (empty($ec_level)) {
        $error = "EC level is required!";
    }
    elseif ($temperature < -10 || $temperature > 60) {
        $error = "Temperature must be between -10°C and 60°C!";
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO soil (Moisture_Level, EC_level, Time_Stamp, Temperature) VALUES ('$moisture_level', '$ec_level', '$time_stamp', '$temperature')");
        echo '<div class="alert alert-success alert-dismissible fade show">Soil added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
    
    if (isset($_POST['edit_soil'])) {
        $soil_id = $_POST['soil_id'];
        $moisture_level = $_POST['moisture_level'];
        $ec_level = $_POST['ec_level'];
        $time_stamp = $_POST['time_stamp'];
        $temperature = $_POST['temperature'];
        
        mysqli_query($conn, "UPDATE soil SET Moisture_Level='$moisture_level', EC_level='$ec_level', Time_Stamp='$time_stamp', Temperature='$temperature' WHERE soil_id='$soil_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Soil updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    
    if (isset($_POST['delete_soil'])) {
        $soil_id = $_POST['soil_id'];
        mysqli_query($conn, "DELETE FROM soil WHERE soil_id='$soil_id'");
        echo '<div class="alert alert-danger alert-dismissible fade show">Soil deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

$soils = mysqli_query($conn, "SELECT * FROM soil ORDER BY soil_id DESC");
?>

<?php if($can_view_only): ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> View-only mode. You cannot modify data.</div>
<?php endif; ?>

<?php if($can_manage): ?>
<!-- Edit Modals -->
<?php 
mysqli_data_seek($soils, 0);
while($soil_modal = mysqli_fetch_assoc($soils)): 
?>
<div class="modal fade" id="editSoil<?php echo $soil_modal['soil_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Soil #<?php echo $soil_modal['soil_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="soil_id" value="<?php echo $soil_modal['soil_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Moisture Level (%)</label>
                        <input type="text" name="moisture_level" class="form-control" value="<?php echo $soil_modal['Moisture_Level']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">EC Level</label>
                        <input type="text" name="ec_level" class="form-control" value="<?php echo $soil_modal['EC_level']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Temperature (°C)</label>
                        <input type="number" name="temperature" class="form-control" step="0.1" value="<?php echo $soil_modal['Temperature']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Time Stamp</label>
                        <input type="datetime-local" name="time_stamp" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($soil_modal['Time_Stamp'])); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_soil" class="btn btn-warning">Update Soil</button>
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
                <h5 class="card-title">Add Soil Data</h5>
                <form method="POST">
                    <!-- <div class="mb-3">
                        <label class="form-label">Soil ID</label>
                        <input type="number" name="soil_id" class="form-control" required>
                    </div> -->
                    <div class="mb-3">
                        <label class="form-label">Moisture Level (%)</label>
                        <input type="text" name="moisture_level" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">EC Level</label>
                        <input type="text" name="ec_level" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Temperature (°C)</label>
                        <input type="number" name="temperature" class="form-control" step="0.1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Time Stamp</label>
                        <input type="datetime-local" name="time_stamp" class="form-control" required>
                    </div>
                    <button type="submit" name="add_soil" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Soil Data
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Soil Records</h5>
                 <div>
        <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Moisture</th><th>EC</th><th>Temp</th><th>Time</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($soils, 0);
                            while($soil = mysqli_fetch_assoc($soils)): 
                            ?>
                            <tr>
                                <td><?php echo $soil['soil_id']; ?></td>
                                <td><?php echo $soil['Moisture_Level']; ?>%</td>
                                <td><?php echo $soil['EC_level']; ?></td>
                                <td><?php echo $soil['Temperature']; ?>°C</td>
                                <td><?php echo $soil['Time_Stamp']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editSoil<?php echo $soil['soil_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this record?');">
                                        <input type="hidden" name="soil_id" value="<?php echo $soil['soil_id']; ?>">
                                        <button type="submit" name="delete_soil" class="btn btn-sm btn-danger">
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
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Soil Records (View Only)</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Moisture</th><th>EC</th><th>Temp</th><th>Time</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($soils, 0);
                            while($soil = mysqli_fetch_assoc($soils)): 
                            ?>
                            <tr>
                                <td><?php echo $soil['soil_id']; ?></td>
                                <td><?php echo $soil['Moisture_Level']; ?>%</td>
                                <td><?php echo $soil['EC_level']; ?></td>
                                <td><?php echo $soil['Temperature']; ?>°C</td>
                                <td><?php echo $soil['Time_Stamp']; ?></td>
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