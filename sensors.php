<?php
$page_title = "Sensor Management";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

// Viewers can ONLY view - redirect if they try to modify
if ($can_view_only && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    echo '<div class="alert alert-danger">You do not have permission to modify data!</div>';
    // Skip the POST processing
}

// Only admin & agronomist can add/edit/delete
if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_sensor'])) {
    $sensor_name = mysqli_real_escape_string($conn, $_POST['sensor_name']);
    $sensor_readings = $_POST['sensor_readings'];
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : '';
    
    $error = '';
    
    if (strlen($sensor_name) < 3) {
        $error = "Sensor name must be at least 3 characters!";
    }
    elseif (!is_numeric($sensor_readings)) {
        $error = "Reading must be a valid number!";
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO sensor_data (sensor_name, sensor_readings, land_id) VALUES ('$sensor_name', '$sensor_readings', '$land_id')");
        echo '<div class="alert alert-success alert-dismissible fade show">Sensor added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
    
    if (isset($_POST['edit_sensor'])) {
        $sensor_id = $_POST['sensor_id'];
        $sensor_name = $_POST['sensor_name'];
        $sensor_readings = $_POST['sensor_readings'];
        $land_id = $_POST['land_id'];
        
        mysqli_query($conn, "UPDATE sensor_data SET sensor_name='$sensor_name', sensor_readings='$sensor_readings', land_id='$land_id' WHERE sensor_id='$sensor_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Sensor updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    
    if (isset($_POST['delete_sensor'])) {
        $sensor_id = $_POST['sensor_id'];
        mysqli_query($conn, "DELETE FROM sensor_data WHERE sensor_id='$sensor_id'");
        echo '<div class="alert alert-danger alert-dismissible fade show">Sensor deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

$sensors = mysqli_query($conn, "SELECT s.*, l.Land_location FROM sensor_data s LEFT JOIN land l ON s.land_id = l.Land_id ORDER BY s.sensor_id DESC");
$lands = mysqli_query($conn, "SELECT * FROM land");
?>

<!-- Show access message -->
<?php if($can_view_only): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> You are in <strong>view-only</strong> mode. You cannot add, edit, or delete data.
</div>
<?php endif; ?>

<!-- Only show Add Form to admin/agronomist -->
<?php if($can_manage): ?>
<!-- Edit Modals -->
<?php 
mysqli_data_seek($sensors, 0);
while($sensor_modal = mysqli_fetch_assoc($sensors)): 
?>
<div class="modal fade" id="editSensor<?php echo $sensor_modal['sensor_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Sensor #<?php echo $sensor_modal['sensor_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="sensor_id" value="<?php echo $sensor_modal['sensor_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Sensor Name</label>
                        <input type="text" name="sensor_name" class="form-control" value="<?php echo $sensor_modal['sensor_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reading Value</label>
                        <input type="number" name="sensor_readings" class="form-control" step="0.01" value="<?php echo $sensor_modal['sensor_readings']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($l = mysqli_fetch_assoc($lands)): 
                                $selected = ($l['Land_id'] == $sensor_modal['land_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $l['Land_id']; ?>" <?php echo $selected; ?>><?php echo $l['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_sensor" class="btn btn-warning">Update Sensor</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search sensors..." onkeyup="searchTable()">
</div>

<script>
function searchTable() {
    var input = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table = document.querySelector('table');
    var rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(function(row) {
        var text = row.textContent.toUpperCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}
</script>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Add Sensor Reading</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Sensor Name</label>
                        <input type="text" name="sensor_name" class="form-control" placeholder="e.g., Temperature Sensor 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reading Value</label>
                        <input type="number" name="sensor_readings" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Associated Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($land = mysqli_fetch_assoc($lands)): ?>
                                <option value="<?php echo $land['Land_id']; ?>"><?php echo $land['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="add_sensor" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Reading
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Sensor Readings</h5>

                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Sensor Name</th><th>Reading</th><th>Land</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($sensors, 0);
                            while($sensor = mysqli_fetch_assoc($sensors)): 
                                $land_loc = isset($sensor['Land_location']) ? $sensor['Land_location'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $sensor['sensor_id']; ?></td>
                                <td><?php echo $sensor['sensor_name']; ?></td>
                                <td><span class="sensor-value"><?php echo $sensor['sensor_readings']; ?></span></td>
                                <td><?php echo $land_loc; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editSensor<?php echo $sensor['sensor_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this reading?');">
                                        <input type="hidden" name="sensor_id" value="<?php echo $sensor['sensor_id']; ?>">
                                        <button type="submit" name="delete_sensor" class="btn btn-sm btn-danger">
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
<!-- View Only Mode -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Sensor Readings (View Only)</h5>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Sensor Name</th><th>Reading</th><th>Land</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($sensors, 0);
                            while($sensor = mysqli_fetch_assoc($sensors)): 
                                $land_loc = isset($sensor['Land_location']) ? $sensor['Land_location'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $sensor['sensor_id']; ?></td>
                                <td><?php echo $sensor['sensor_name']; ?></td>
                                <td><span class="sensor-value"><?php echo $sensor['sensor_readings']; ?></span></td>
                                <td><?php echo $land_loc; ?></td>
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