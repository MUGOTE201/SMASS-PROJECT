<?php
$page_title = "Farmers Management";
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
if (isset($_POST['edit_farmer'])) {
    $farmer_id = $_POST['farmer_id'];
    $farmer_name = $_POST['farmer_name'];
    $tel = $_POST['tel'];
    $address = $_POST['address'];
    
    mysqli_query($conn, "UPDATE farmer SET Farmer_name='$farmer_name', Tel='$tel', Address='$address' WHERE Farmer_id='$farmer_id'");
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Farmer updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
}

// ADD FARMER
if (isset($_POST['add_farmer'])) {
    $farmer_name = mysqli_real_escape_string($conn, $_POST['farmer_name']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $error = '';
    
    // Validate name
    if (strlen($farmer_name) < 3) {
        $error = "Name must be at least 3 characters!";
    }
    // Validate phone
    elseif (!preg_match('/^[0-9+]+$/', $tel)) {
        $error = "Phone number must contain only numbers!";
    }
    elseif (strlen($tel) < 10) {
        $error = "Phone number must be at least 10 digits!";
    }
    // Check duplicate phone
    else {
        $check = mysqli_query($conn, "SELECT * FROM farmer WHERE Tel='$tel'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Phone number already exists!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO farmer (Farmer_name, Tel, Address) VALUES ('$farmer_name', '$tel', '$address')");
        echo '<div class="alert alert-success alert-dismissible fade show">Farmer added successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Handle Delete
if (isset($_POST['delete_farmer'])) {
    $farmer_id = $_POST['farmer_id'];
    mysqli_query($conn, "DELETE FROM farmer WHERE Farmer_id='$farmer_id'");
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Farmer deleted!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
}

$farmers = mysqli_query($conn, "SELECT * FROM farmer ORDER BY Farmer_id DESC");
?>

<!-- Edit Modals Container - OUTSIDE the table -->
<?php 
mysqli_data_seek($farmers, 0);
while($farmer_modal = mysqli_fetch_assoc($farmers)): 
?>
<div class="modal fade" id="editModal<?php echo $farmer_modal['Farmer_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Farmer #<?php echo $farmer_modal['Farmer_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="farmer_id" value="<?php echo $farmer_modal['Farmer_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Farmer Name</label>
                        <input type="text" name="farmer_name" class="form-control" value="<?php echo $farmer_modal['Farmer_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telephone</label>
                        <input type="text" name="tel" class="form-control" value="<?php echo $farmer_modal['Tel']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" required><?php echo $farmer_modal['Address']; ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_farmer" class="btn btn-warning">Update Farmer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search farmers..." onkeyup="searchTable()">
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
                <h5 class="card-title">Add New Farmer</h5>
                <form method="POST">
                    <!-- <div class="mb-3">
                        <label class="form-label">Farmer ID</label>
                        <input type="number" name="farmer_id" class="form-control" required>
                    </div> -->
                    <div class="mb-3">
                        <label class="form-label">Farmer Name</label>
                        <input type="text" name="farmer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telephone</label>
                        <input type="text" name="tel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="add_farmer" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Farmer
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Farmers List</h5>
         <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Telephone</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($farmers, 0);
                            while($farmer = mysqli_fetch_assoc($farmers)): 
                            ?>
                            <tr>
                                <td><?php echo $farmer['Farmer_id']; ?></td>
                                <td><?php echo $farmer['Farmer_name']; ?></td>
                                <td><?php echo $farmer['Tel']; ?></td>
                                <td><?php echo $farmer['Address']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $farmer['Farmer_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this farmer?');">
                                        <input type="hidden" name="farmer_id" value="<?php echo $farmer['Farmer_id']; ?>">
                                        <button type="submit" name="delete_farmer" class="btn btn-sm btn-danger">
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