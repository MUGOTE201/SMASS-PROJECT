<?php
$page_title = "Recommendations";
session_start();
include 'config/database.php';
include 'includes/auth_check.php';
include 'includes/header.php';

if (!$can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    echo '<div class="alert alert-danger">You do not have permission to modify data!</div>';
}

if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_recommendation'])) {
    $farmer_id = $_POST['farmer_id'];
    $crop_id = $_POST['crop_id'];
    $action = mysqli_real_escape_string($conn, $_POST['action']);
    $time_stamp = date('Y-m-d H:i:s');
    
    $error = '';
    
    if (empty($farmer_id)) {
        $error = "Please select a farmer!";
    }
    elseif (empty($crop_id)) {
        $error = "Please select a crop!";
    }
    elseif (strlen($action) < 10) {
        $error = "Recommendation must be at least 10 characters!";
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO recommendation (farmer_id, crop_id, action, time_stamp) VALUES ('$farmer_id', '$crop_id', '$action', '$time_stamp')");
        echo '<div class="alert alert-success alert-dismissible fade show">Recommendation sent!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
    
    if (isset($_POST['edit_recommendation'])) {
        $recommendation_id = $_POST['recommendation_id'];
        $farmer_id = $_POST['farmer_id'];
        $crop_id = $_POST['crop_id'];
        $action = $_POST['action'];
        
        mysqli_query($conn, "UPDATE recommendation SET farmer_id='$farmer_id', crop_id='$crop_id', action='$action' WHERE recommendation_id='$recommendation_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Recommendation updated!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    
    if (isset($_POST['delete_recommendation'])) {
        $recommendation_id = $_POST['recommendation_id'];
        mysqli_query($conn, "DELETE FROM recommendation WHERE recommendation_id='$recommendation_id'");
        echo '<div class="alert alert-danger alert-dismissible fade show">Recommendation deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

$recommendations = mysqli_query($conn, "SELECT r.*, f.Farmer_name, c.crop_name FROM recommendation r LEFT JOIN farmer f ON r.farmer_id = f.Farmer_id LEFT JOIN crop c ON r.crop_id = c.crop_id ORDER BY r.recommendation_id DESC");
$farmers = mysqli_query($conn, "SELECT * FROM farmer");
$crops = mysqli_query($conn, "SELECT * FROM crop");
?>

<?php if($can_view_only): ?>
<div class="alert alert-info"><i class="bi bi-info-circle"></i> View-only mode. You cannot modify data.</div>
<?php endif; ?>

<?php if($can_manage): ?>
<!-- Edit Modals -->
<?php 
mysqli_data_seek($recommendations, 0);
while($rec_modal = mysqli_fetch_assoc($recommendations)): 
?>
<div class="modal fade" id="editRec<?php echo $rec_modal['recommendation_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Recommendation #<?php echo $rec_modal['recommendation_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="recommendation_id" value="<?php echo $rec_modal['recommendation_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Farmer</label>
                        <select name="farmer_id" class="form-control" required>
                            <?php 
                            mysqli_data_seek($farmers, 0);
                            while($f = mysqli_fetch_assoc($farmers)): 
                                $selected = ($f['Farmer_id'] == $rec_modal['farmer_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $f['Farmer_id']; ?>" <?php echo $selected; ?>><?php echo $f['Farmer_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Crop</label>
                        <select name="crop_id" class="form-control" required>
                            <?php 
                            mysqli_data_seek($crops, 0);
                            while($c = mysqli_fetch_assoc($crops)): 
                                $selected = ($c['crop_id'] == $rec_modal['crop_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $c['crop_id']; ?>" <?php echo $selected; ?>><?php echo $c['crop_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Action</label>
                        <textarea name="action" class="form-control" rows="4" required><?php echo $rec_modal['action']; ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_recommendation" class="btn btn-warning">Update</button>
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
                <h5 class="card-title">Create Recommendation</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Farmer</label>
                        <select name="farmer_id" class="form-control" required>
                            <option value="">Select Farmer</option>
                            <?php 
                            mysqli_data_seek($farmers, 0);
                            while($farmer = mysqli_fetch_assoc($farmers)): ?>
                                <option value="<?php echo $farmer['Farmer_id']; ?>"><?php echo $farmer['Farmer_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Crop</label>
                        <select name="crop_id" class="form-control" required>
                            <option value="">Select Crop</option>
                            <?php 
                            mysqli_data_seek($crops, 0);
                            while($crop = mysqli_fetch_assoc($crops)): ?>
                                <option value="<?php echo $crop['crop_id']; ?>"><?php echo $crop['crop_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Action</label>
                        <textarea name="action" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" name="add_recommendation" class="btn btn-primary">
                        <i class="bi bi-lightbulb"></i> Send Recommendation
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Recommendation History</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Farmer</th><th>Crop</th><th>Action</th><th>Time</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($recommendations, 0);
                            while($rec = mysqli_fetch_assoc($recommendations)): 
                                $farmer_name = isset($rec['Farmer_name']) ? $rec['Farmer_name'] : 'N/A';
                                $crop_name = isset($rec['crop_name']) ? $rec['crop_name'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $rec['recommendation_id']; ?></td>
                                <td><?php echo $farmer_name; ?></td>
                                <td><?php echo $crop_name; ?></td>
                                <td><?php echo $rec['action']; ?></td>
                                <td><?php echo $rec['time_stamp']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editRec<?php echo $rec['recommendation_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this?');">
                                        <input type="hidden" name="recommendation_id" value="<?php echo $rec['recommendation_id']; ?>">
                                        <button type="submit" name="delete_recommendation" class="btn btn-sm btn-danger">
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
                <h5 class="card-title">Recommendations (View Only)</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Farmer</th><th>Crop</th><th>Action</th><th>Time</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($recommendations, 0);
                            while($rec = mysqli_fetch_assoc($recommendations)): 
                                $farmer_name = isset($rec['Farmer_name']) ? $rec['Farmer_name'] : 'N/A';
                                $crop_name = isset($rec['crop_name']) ? $rec['crop_name'] : 'N/A';
                            ?>
                            <tr>
                                <td><?php echo $rec['recommendation_id']; ?></td>
                                <td><?php echo $farmer_name; ?></td>
                                <td><?php echo $crop_name; ?></td>
                                <td><?php echo $rec['action']; ?></td>
                                <td><?php echo $rec['time_stamp']; ?></td>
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