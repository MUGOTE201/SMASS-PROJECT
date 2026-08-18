<?php
$page_title = "Land Management";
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

// Handle Edit
if (isset($_POST['edit_land'])) {
    $land_id = $_POST['land_id'];
    $land_location = $_POST['land_location'];
    $land_size = $_POST['land_size'];
    $soil_id = $_POST['soil_id'];
    
    mysqli_query($conn, "UPDATE land SET Land_location='$land_location', Land_Size='$land_size', soil_id='$soil_id' WHERE Land_id='$land_id'");
    echo '<div class="alert alert-success alert-dismissible fade show">Land updated successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// ADD LAND
if (isset($_POST['add_land'])) {
    $land_location = mysqli_real_escape_string($conn, $_POST['land_location']);
    $land_size = $_POST['land_size'];
    $soil_id = !empty($_POST['soil_id']) ? $_POST['soil_id'] : 'NULL';
    
    $error = '';
    
    if (strlen($land_location) < 3) {
        $error = "Location must be at least 3 characters!";
    }
    elseif (!is_numeric($land_size) || $land_size <= 0) {
        $error = "Land size must be a positive number!";
    }
    else {
        $check = mysqli_query($conn, "SELECT * FROM land WHERE Land_location='$land_location'");
        if (mysqli_num_rows($check) > 0) {
            $error = "This location already exists!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO land (Land_location, Land_Size, soil_id) VALUES ('$land_location', '$land_size', $soil_id)");
        echo '<div class="alert alert-success alert-dismissible fade show">Land added!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

if (isset($_POST['delete_land'])) {
    $land_id = $_POST['land_id'];
    mysqli_query($conn, "DELETE FROM land WHERE Land_id='$land_id'");
    echo '<div class="alert alert-danger alert-dismissible fade show">Land deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$lands = mysqli_query($conn, "SELECT l.*, s.Moisture_Level FROM land l LEFT JOIN soil s ON l.soil_id = s.soil_id ORDER BY l.Land_id DESC");
$soils = mysqli_query($conn, "SELECT * FROM soil");
?>

<!-- Edit Modals - OUTSIDE table -->
<?php 
mysqli_data_seek($lands, 0);
while($land_modal = mysqli_fetch_assoc($lands)): 
?>
<div class="modal fade" id="editLand<?php echo $land_modal['Land_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Land #<?php echo $land_modal['Land_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="land_id" value="<?php echo $land_modal['Land_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Land Location</label>
                        <input type="text" name="land_location" class="form-control" value="<?php echo $land_modal['Land_location']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land Size (Hectares)</label>
                        <input type="text" name="land_size" class="form-control" value="<?php echo $land_modal['Land_Size']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Associated Soil</label>
                        <select name="soil_id" class="form-control">
                            <option value="">Select Soil</option>
                            <?php 
                            mysqli_data_seek($soils, 0);
                            while($s = mysqli_fetch_assoc($soils)): 
                                $selected = ($s['soil_id'] == $land_modal['soil_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $s['soil_id']; ?>" <?php echo $selected; ?>>Soil #<?php echo $s['soil_id']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_land" class="btn btn-warning">Update Land</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search lands..." onkeyup="searchTable()">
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
                <h5 class="card-title">Add New Land</h5>
                <form method="POST">
                    <!-- <div class="mb-3">
                        <label class="form-label">Land ID</label>
                        <input type="number" name="land_id" class="form-control" required>
                    </div> -->
                    <div class="mb-3">
                        <label class="form-label">Land Location</label>
                        <input type="text" name="land_location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land Size (Hectares)</label>
                        <input type="text" name="land_size" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Associated Soil</label>
                        <select name="soil_id" class="form-control">
                            <option value="">Select Soil</option>
                            <?php 
                            mysqli_data_seek($soils, 0);
                            while($soil = mysqli_fetch_assoc($soils)): ?>
                                <option value="<?php echo $soil['soil_id']; ?>">Soil #<?php echo $soil['soil_id']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="add_land" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Land
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Land List</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Location</th><th>Size</th><th>Soil</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($land = mysqli_fetch_assoc($lands)): 
                            ?>
                            <tr>
                                <td><?php echo $land['Land_id']; ?></td>
                                <td><?php echo $land['Land_location']; ?></td>
                                <td><?php echo $land['Land_Size']; ?> ha</td>
                                <td><?php echo isset($land['soil_id']) ? 'Soil #'.$land['soil_id'] : 'N/A'; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editLand<?php echo $land['Land_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this land?');">
                                        <input type="hidden" name="land_id" value="<?php echo $land['Land_id']; ?>">
                                        <button type="submit" name="delete_land" class="btn btn-sm btn-danger">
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