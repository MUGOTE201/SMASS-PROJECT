<?php
$page_title = "Irrigation Management";
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/auth_check.php';
include 'includes/header.php';


$user = getCurrentUser();
$farmer_id = $user['farmer_id'];

if (isset($_POST['edit_irrigation'])) {
    $irrigation_id = $_POST['irrigation_id'];
    $pump_status = $_POST['pump_status'];
    $water_volume = $_POST['water_volume'];
    $time_stamp = $_POST['time_stamp'];
    $land_id = $_POST['land_id'];
    
    mysqli_query($conn, "UPDATE irrigation_data SET pump_status='$pump_status', water_volume='$water_volume', time_stamp='$time_stamp', Land_id='$land_id' WHERE irrigation_id='$irrigation_id'");
    echo '<div class="alert alert-success alert-dismissible fade show">Irrigation updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

if (isset($_POST['add_irrigation'])) {
    $pump_status = $_POST['pump_status'];
    $water_volume = $_POST['water_volume'];
    $time_stamp = $_POST['time_stamp'];
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : '';
    
    $error = '';
    
    if (empty($water_volume)) {
        $error = "Water volume is required!";
    }
    elseif (empty($time_stamp)) {
        $error = "Time stamp is required!";
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO irrigation_data (pump_status, water_volume, time_stamp, Land_id) VALUES ('$pump_status', '$water_volume', '$time_stamp', '$land_id')");
        echo '<div class="alert alert-success alert-dismissible fade show">Irrigation added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

if (isset($_POST['delete_irrigation'])) {
    $irrigation_id = $_POST['irrigation_id'];
    mysqli_query($conn, "DELETE FROM irrigation_data WHERE irrigation_id='$irrigation_id'");
    echo '<div class="alert alert-danger alert-dismissible fade show">Irrigation deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$irrigations = mysqli_query($conn, "SELECT i.*, l.Land_location FROM irrigation_data i LEFT JOIN land l ON i.Land_id = l.Land_id ORDER BY i.irrigation_id DESC");
$lands = mysqli_query($conn, "SELECT * FROM land");
?>

<!-- Edit Modals -->
<?php 
mysqli_data_seek($irrigations, 0);
while($irrigation_modal = mysqli_fetch_assoc($irrigations)): 
?>
<div class="modal fade" id="editIrrigation<?php echo $irrigation_modal['irrigation_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Irrigation #<?php echo $irrigation_modal['irrigation_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="irrigation_id" value="<?php echo $irrigation_modal['irrigation_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Pump Status</label>
                        <select name="pump_status" class="form-control">
                            <option value="ON" <?php echo ($irrigation_modal['pump_status'] == 'ON') ? 'selected' : ''; ?>>ON</option>
                            <option value="OFF" <?php echo ($irrigation_modal['pump_status'] == 'OFF') ? 'selected' : ''; ?>>OFF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Water Volume (Liters)</label>
                        <input type="text" name="water_volume" class="form-control" value="<?php echo $irrigation_modal['water_volume']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Time Stamp</label>
                        <input type="datetime-local" name="time_stamp" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($irrigation_modal['time_stamp'])); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($l = mysqli_fetch_assoc($lands)): 
                                $selected = ($l['Land_id'] == $irrigation_modal['Land_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $l['Land_id']; ?>" <?php echo $selected; ?>><?php echo $l['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_irrigation" class="btn btn-warning">Update Irrigation</button>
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
                <h5 class="card-title">Add Irrigation Record</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pump Status</label>
                        <select name="pump_status" class="form-control">
                            <option value="ON">ON</option>
                            <option value="OFF">OFF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Water Volume (Liters)</label>
                        <input type="text" name="water_volume" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Time Stamp</label>
                        <input type="datetime-local" name="time_stamp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($land = mysqli_fetch_assoc($lands)): ?>
                                <option value="<?php echo $land['Land_id']; ?>"><?php echo $land['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="add_irrigation" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Record
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Irrigation History</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Pump</th><th>Volume</th><th>Time</th><th>Land</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($irrigations, 0);
                            while($irrigation = mysqli_fetch_assoc($irrigations)): 
                                $pump_class = ($irrigation['pump_status'] == 'ON') ? 'success' : 'secondary';
                                $land_loc = isset($irrigation['Land_location']) ? $irrigation['Land_location'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $irrigation['irrigation_id']; ?></td>
                                <td><span class="badge bg-<?php echo $pump_class; ?>"><?php echo $irrigation['pump_status']; ?></span></td>
                                <td><?php echo $irrigation['water_volume']; ?> L</td>
                                <td><?php echo $irrigation['time_stamp']; ?></td>
                                <td><?php echo $land_loc; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editIrrigation<?php echo $irrigation['irrigation_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this record?');">
                                        <input type="hidden" name="irrigation_id" value="<?php echo $irrigation['irrigation_id']; ?>">
                                        <button type="submit" name="delete_irrigation" class="btn btn-sm btn-danger">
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

<?php include 'includes/footer.php'; ?>