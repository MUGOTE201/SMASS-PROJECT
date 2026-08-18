<?php
$page_title = "Alert System";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

if (!$can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    echo '<div class="alert alert-danger">You do not have permission to modify data!</div>';
}

if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_alert'])) {
    $alert_type = mysqli_real_escape_string($conn, $_POST['alert_type']);
    $land_id = !empty($_POST['land_id']) ? $_POST['land_id'] : 'NULL';
    
    $error = '';
    
    if (strlen($alert_type) < 5) {
        $error = "Alert message must be at least 5 characters!";
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO alert (alert_type, Land_id) VALUES ('$alert_type', $land_id)");
        echo '<div class="alert alert-success alert-dismissible fade show">Alert created!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
    
    if (isset($_POST['edit_alert'])) {
        $alert_id = $_POST['alert_id'];
        $alert_type = $_POST['alert_type'];
        $land_id = !empty($_POST['land_id']) ? $_POST['land_id'] : 'NULL';
        $weather_id = !empty($_POST['weather_id']) ? $_POST['weather_id'] : 'NULL';
        $sensor_id = !empty($_POST['sensor_id']) ? $_POST['sensor_id'] : 'NULL';
        
        mysqli_query($conn, "UPDATE alert SET alert_type='$alert_type', Land_id=$land_id, weather_id=$weather_id, sensor_id=$sensor_id WHERE alert_id='$alert_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Alert updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    
    if (isset($_POST['delete_alert'])) {
        $alert_id = $_POST['alert_id'];
        mysqli_query($conn, "DELETE FROM alert WHERE alert_id='$alert_id'");
        echo '<div class="alert alert-danger alert-dismissible fade show">Alert deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

$alerts = mysqli_query($conn, "SELECT a.*, l.Land_location, s.sensor_name FROM alert a LEFT JOIN land l ON a.Land_id = l.Land_id LEFT JOIN sensor_data s ON a.sensor_id = s.sensor_id ORDER BY a.alert_id DESC");
$lands = mysqli_query($conn, "SELECT * FROM land");
$sensors = mysqli_query($conn, "SELECT * FROM sensor_data");
$weathers = mysqli_query($conn, "SELECT * FROM weather_data");
?>

<?php if($can_view_only): ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> View-only mode. You cannot modify data.</div>
<?php endif; ?>

<?php if($can_manage): ?>
<!-- Edit Modals -->
<?php 
mysqli_data_seek($alerts, 0);
while($alert_modal = mysqli_fetch_assoc($alerts)): 
?>
<div class="modal fade" id="editAlert<?php echo $alert_modal['alert_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Alert #<?php echo $alert_modal['alert_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="alert_id" value="<?php echo $alert_modal['alert_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Alert Type</label>
                        <input type="text" name="alert_type" class="form-control" value="<?php echo $alert_modal['alert_type']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Related Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">None</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($l = mysqli_fetch_assoc($lands)): 
                                $selected = ($l['Land_id'] == $alert_modal['Land_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $l['Land_id']; ?>" <?php echo $selected; ?>><?php echo $l['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_alert" class="btn btn-warning">Update Alert</button>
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
                <h5 class="card-title">Generate Alert</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Alert Type</label>
                        <input type="text" name="alert_type" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">None</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($land = mysqli_fetch_assoc($lands)): ?>
                                <option value="<?php echo $land['Land_id']; ?>"><?php echo $land['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="add_alert" class="btn btn-primary">
                        <i class="bi bi-bell"></i> Create Alert
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Alert History</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Alert</th><th>Land</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($alerts, 0);
                            while($alert = mysqli_fetch_assoc($alerts)): 
                                $land_loc = isset($alert['Land_location']) ? $alert['Land_location'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $alert['alert_id']; ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo $alert['alert_type']; ?></span></td>
                                <td><?php echo $land_loc; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAlert<?php echo $alert['alert_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this alert?');">
                                        <input type="hidden" name="alert_id" value="<?php echo $alert['alert_id']; ?>">
                                        <button type="submit" name="delete_alert" class="btn btn-sm btn-danger">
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
                <h5 class="card-title">Alert History (View Only)</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Alert</th><th>Land</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($alerts, 0);
                            while($alert = mysqli_fetch_assoc($alerts)): 
                                $land_loc = isset($alert['Land_location']) ? $alert['Land_location'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $alert['alert_id']; ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo $alert['alert_type']; ?></span></td>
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