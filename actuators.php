<?php
$page_title = "Actuator Control";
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

if (isset($_POST['edit_actuator'])) {
    $actuator_id = $_POST['actuator_id'];
    $actuator_name = $_POST['actuator_name'];
    $actuator_readings = $_POST['actuator_readings'];
    $land_id = $_POST['land_id'];
    
    mysqli_query($conn, "UPDATE actuator_data SET actuator_name='$actuator_name', actuator_readings='$actuator_readings', Land_id='$land_id' WHERE actuator_id='$actuator_id'");
    echo '<div class="alert alert-success alert-dismissible fade show">Actuator updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

if (isset($_POST['add_actuator'])) {
    $actuator_name = mysqli_real_escape_string($conn, $_POST['actuator_name']);
    $actuator_readings = $_POST['actuator_readings'];
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : '';
    
    $error = '';
    
    if (strlen($actuator_name) < 3) {
        $error = "Actuator name must be at least 3 characters!";
    }
    else {
        $check = mysqli_query($conn, "SELECT * FROM actuator_data WHERE actuator_name='$actuator_name' AND Land_id='$land_id'");
        if (mysqli_num_rows($check) > 0) {
            $error = "This actuator already exists on the selected land!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO actuator_data (actuator_name, actuator_readings, Land_id) VALUES ('$actuator_name', '$actuator_readings', '$land_id')");
        echo '<div class="alert alert-success alert-dismissible fade show">Actuator added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

if (isset($_POST['update_actuator'])) {
    $actuator_id = $_POST['actuator_id'];
    $actuator_readings = $_POST['actuator_readings'];
    mysqli_query($conn, "UPDATE actuator_data SET actuator_readings='$actuator_readings' WHERE actuator_id='$actuator_id'");
    echo '<div class="alert alert-info alert-dismissible fade show">Status toggled!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

if (isset($_POST['delete_actuator'])) {
    $actuator_id = $_POST['actuator_id'];
    mysqli_query($conn, "DELETE FROM actuator_data WHERE actuator_id='$actuator_id'");
    echo '<div class="alert alert-danger alert-dismissible fade show">Actuator deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$actuators = mysqli_query($conn, "SELECT a.*, l.Land_location FROM actuator_data a LEFT JOIN land l ON a.Land_id = l.Land_id ORDER BY a.actuator_id DESC");
$lands = mysqli_query($conn, "SELECT * FROM land");
?>

<!-- Edit Modals -->
<?php 
mysqli_data_seek($actuators, 0);
while($actuator_modal = mysqli_fetch_assoc($actuators)): 
?>
<div class="modal fade" id="editActuator<?php echo $actuator_modal['actuator_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Actuator #<?php echo $actuator_modal['actuator_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="actuator_id" value="<?php echo $actuator_modal['actuator_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Actuator Name</label>
                        <input type="text" name="actuator_name" class="form-control" value="<?php echo $actuator_modal['actuator_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="actuator_readings" class="form-control">
                            <option value="ON" <?php echo ($actuator_modal['actuator_readings'] == 'ON') ? 'selected' : ''; ?>>ON</option>
                            <option value="OFF" <?php echo ($actuator_modal['actuator_readings'] == 'OFF') ? 'selected' : ''; ?>>OFF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($l = mysqli_fetch_assoc($lands)): 
                                $selected = ($l['Land_id'] == $actuator_modal['Land_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $l['Land_id']; ?>" <?php echo $selected; ?>><?php echo $l['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_actuator" class="btn btn-warning">Update Actuator</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search actuators..." onkeyup="searchTable()">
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
                <h5 class="card-title">Add Actuator</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Actuator Name</label>
                        <input type="text" name="actuator_name" class="form-control" placeholder="e.g., Water Pump 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status/Reading</label>
                        <select name="actuator_readings" class="form-control">
                            <option value="ON">ON</option>
                            <option value="OFF">OFF</option>
                        </select>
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
                    <button type="submit" name="add_actuator" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Actuator
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Actuator Control Panel</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Status</th><th>Land</th><th>Control</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($actuators, 0);
                            while($actuator = mysqli_fetch_assoc($actuators)): 
                                $is_on = ($actuator['actuator_readings'] == 'ON');
                                $status_class = $is_on ? 'success' : 'danger';
                                $land_loc = isset($actuator['Land_location']) ? $actuator['Land_location'] : 'N/A';
                                $new_status = $is_on ? 'OFF' : 'ON';
                                $btn_class = $is_on ? 'warning' : 'success';
                            ?>
                            <tr>
                                <td><?php echo $actuator['actuator_id']; ?></td>
                                <td><?php echo $actuator['actuator_name']; ?></td>
                                <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $actuator['actuator_readings']; ?></span></td>
                                <td><?php echo $land_loc; ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="actuator_id" value="<?php echo $actuator['actuator_id']; ?>">
                                        <input type="hidden" name="actuator_readings" value="<?php echo $new_status; ?>">
                                        <button type="submit" name="update_actuator" class="btn btn-sm btn-<?php echo $btn_class; ?>">
                                            Turn <?php echo $new_status; ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editActuator<?php echo $actuator['actuator_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this actuator?');">
                                        <input type="hidden" name="actuator_id" value="<?php echo $actuator['actuator_id']; ?>">
                                        <button type="submit" name="delete_actuator" class="btn btn-sm btn-danger">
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