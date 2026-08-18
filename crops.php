<?php
$page_title = "Crop Management";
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

// ADD CROP
if (isset($_POST['add_crop'])) {
    $crop_type = $_POST['crop_type'];
    
    // Get crop name from dropdown OR custom input
    $crop_name = !empty($_POST['crop_name']) ? $_POST['crop_name'] : $_POST['crop_name_custom'];
    $crop_name = mysqli_real_escape_string($conn, $crop_name);
    
    $crop_threshold = $_POST['crop_threshold'];
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : '';
    
    $error = '';
    
    if (empty($crop_type)) {
        $error = "Please select a crop type!";
    }
    elseif (empty($crop_name)) {
        $error = "Please select or enter a crop name!";
    }
    elseif ($crop_threshold < 0 || $crop_threshold > 100) {
        $error = "Threshold must be between 0 and 100!";
    }
    else {
        // Check duplicate
        if (!empty($land_id)) {
            $check = mysqli_query($conn, "SELECT * FROM crop WHERE crop_name='$crop_name' AND land_id='$land_id'");
        } else {
            $check = mysqli_query($conn, "SELECT * FROM crop WHERE crop_name='$crop_name' AND land_id IS NULL");
        }
        if (mysqli_num_rows($check) > 0) {
            $error = "This crop already exists on the selected land!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "INSERT INTO crop (crop_type, crop_name, crop_threshold, land_id) VALUES ('$crop_type', '$crop_name', '$crop_threshold', '$land_id')");
        echo '<div class="alert alert-success alert-dismissible fade show">Crop added successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// EDIT CROP
if (isset($_POST['edit_crop'])) {
    $crop_id = $_POST['crop_id'];
    $crop_type = $_POST['crop_type'];
    $crop_name = mysqli_real_escape_string($conn, $_POST['crop_name']);
    $crop_threshold = $_POST['crop_threshold'];
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : '';
    
    $error = '';
    
    if (empty($crop_type)) {
        $error = "Please select a crop type!";
    }
    elseif (empty($crop_name)) {
        $error = "Crop name is required!";
    }
    elseif ($crop_threshold < 0 || $crop_threshold > 100) {
        $error = "Threshold must be between 0 and 100!";
    }
    else {
        // Check duplicate (exclude current crop)
        if (!empty($land_id)) {
            $check = mysqli_query($conn, "SELECT * FROM crop WHERE crop_name='$crop_name' AND land_id='$land_id' AND crop_id != '$crop_id'");
        } else {
            $check = mysqli_query($conn, "SELECT * FROM crop WHERE crop_name='$crop_name' AND land_id IS NULL AND crop_id != '$crop_id'");
        }
        if (mysqli_num_rows($check) > 0) {
            $error = "This crop already exists on the selected land!";
        }
    }
    
    if (empty($error)) {
        mysqli_query($conn, "UPDATE crop SET crop_type='$crop_type', crop_name='$crop_name', crop_threshold='$crop_threshold', land_id='$land_id' WHERE crop_id='$crop_id'");
        echo '<div class="alert alert-success alert-dismissible fade show">Crop updated successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">'.$error.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// DELETE CROP
if (isset($_POST['delete_crop'])) {
    $crop_id = $_POST['crop_id'];
    mysqli_query($conn, "DELETE FROM crop WHERE crop_id='$crop_id'");
    echo '<div class="alert alert-danger alert-dismissible fade show">Crop deleted!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$crops = mysqli_query($conn, "SELECT c.*, l.Land_location FROM crop c LEFT JOIN land l ON c.land_id = l.Land_id ORDER BY c.crop_id DESC");
$lands = mysqli_query($conn, "SELECT * FROM land");
?>

<!-- Edit Modals - OUTSIDE table -->
<?php 
mysqli_data_seek($crops, 0);
while($crop_modal = mysqli_fetch_assoc($crops)): 
?>
<div class="modal fade" id="editCrop<?php echo $crop_modal['crop_id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Crop #<?php echo $crop_modal['crop_id']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="crop_id" value="<?php echo $crop_modal['crop_id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Crop Type</label>
                        <input type="text" name="crop_type" class="form-control" value="<?php echo $crop_modal['crop_type']; ?>" required>
                    </div>
                    <div class="mb-3">
    <label class="form-label">Crop Name</label>
    <select name="crop_name" class="form-control" required>
        <?php 
        $cropTypes = array(
            'Cereal' => array('Maize','Wheat','Rice','Sorghum','Millet','Barley','Oats','Teff'),
            'Vegetable' => array('Tomatoes','Onions','Cabbage','Kale','Spinach','Carrots','Broccoli','Lettuce','Peppers','Cauliflower'),
            'Fruit' => array('Mangoes','Bananas','Oranges','Pineapples','Avocados','Papaya','Watermelon','Apples','Grapes','Lemons'),
            'Legume' => array('Beans','Peas','Groundnuts','Soybeans','Lentils','Chickpeas','Cowpeas','Green Gram'),
            'Tuber' => array('Potatoes','Cassava','Sweet Potatoes','Yams','Taro','Arrowroot'),
            'Oilseed' => array('Sunflower','Sesame','Castor','Canola','Safflower'),
            'Fiber' => array('Cotton','Sisal','Flax','Hemp','Jute'),
            'Beverage' => array('Coffee','Tea','Cocoa'),
            'Spice' => array('Chili','Ginger','Turmeric','Black Pepper','Cardamom','Cinnamon','Vanilla','Cloves'),
            'Other' => array('Sugarcane','Tobacco','Fodder','Pasture Grass','Flowers')
        );
        
        
        foreach ($cropTypes as $type => $crop_list) {
            foreach ($crop_list as $c) {
                $selected = ($c == $crop_modal['crop_name']) ? 'selected' : '';
                echo "<option value='$c' $selected>$c ($type)</option>";
            }
        }
        
        // If crop name is custom (not in list), show it
        $found = false;
        foreach ($cropTypes as $crop_list) {
            if (in_array($crop_modal['crop_name'], $crop_list)) {
                $found = true;
                break;
            }
        }
        if (!$found && !empty($crop_modal['crop_name'])) {
            echo "<option value='".$crop_modal['crop_name']."' selected>".$crop_modal['crop_name']." (Custom)</option>";
        }
        ?>
    </select>
</div>
                    <div class="mb-3">
                        <label class="form-label">Crop Threshold</label>
                        <input type="number" name="crop_threshold" class="form-control" value="<?php echo $crop_modal['crop_threshold']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Land</label>
                        <select name="land_id" class="form-control">
                            <option value="">Select Land</option>
                            <?php 
                            mysqli_data_seek($lands, 0);
                            while($l = mysqli_fetch_assoc($lands)): 
                                $selected = ($l['Land_id'] == $crop_modal['land_id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $l['Land_id']; ?>" <?php echo $selected; ?>><?php echo $l['Land_location']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_crop" class="btn btn-warning">Update Crop</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search crops..." onkeyup="searchTable()">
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
            <h5 class="card-title">Add New Crop</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Crop Type</label>
                    <select name="crop_type" class="form-control" id="cropType" onchange="updateCropNames()" required>
                        <option value="">-- Select Crop Type --</option>
                        <option value="Cereal">Cereal</option>
                        <option value="Vegetable">Vegetable</option>
                        <option value="Fruit">Fruit</option>
                        <option value="Legume">Legume</option>
                        <option value="Tuber">Tuber</option>
                        <option value="Oilseed">Oilseed</option>
                        <option value="Fiber">Fiber Crop</option>
                        <option value="Beverage">Beverage Crop</option>
                        <option value="Spice">Spice</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Crop Name</label>
                    <select name="crop_name" class="form-control" id="cropName" required>
                        <option value="">-- Select Crop Type First --</option>
                    </select>
                    <small class="text-muted">Or type a custom name below</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Or Enter Custom Crop Name</label>
                    <input type="text" name="crop_name_custom" id="cropNameCustom" class="form-control" placeholder="Enter if not in list above">
                </div>
                <div class="mb-3">
                    <label class="form-label">Threshold (0-100)</label>
                    <input type="number" name="crop_threshold" class="form-control" value="50" required min="0" max="100">
                    <small class="text-muted">Moisture threshold percentage</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Land</label>
                    <select name="land_id" class="form-control">
                        <option value="">Select Land (Optional)</option>
                        <?php 
                        mysqli_data_seek($lands, 0);
                        while($land = mysqli_fetch_assoc($lands)): ?>
                            <option value="<?php echo $land['Land_id']; ?>">
                                <?php echo $land['Land_location']; ?> (<?php echo $land['Land_Size']; ?> ha)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" name="add_crop" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Crop
                </button>
            </form>
        </div>
    </div>
</div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Crops List</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Type</th><th>Name</th><th>Threshold</th><th>Land</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            mysqli_data_seek($crops, 0);
                            while($crop = mysqli_fetch_assoc($crops)): 
                            ?>
                            <tr>
                                <td><?php echo $crop['crop_id']; ?></td>
                                <td><?php echo $crop['crop_type']; ?></td>
                                <td><?php echo $crop['crop_name']; ?></td>
                                <td><?php echo $crop['crop_threshold']; ?></td>
                                <td><?php echo isset($crop['Land_location']) ? $crop['Land_location'] : 'N/A'; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editCrop<?php echo $crop['crop_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this crop?');">
                                        <input type="hidden" name="crop_id" value="<?php echo $crop['crop_id']; ?>">
                                        <button type="submit" name="delete_crop" class="btn btn-sm btn-danger">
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

<script>
// Crop database by type
const cropDatabase = {
    'Cereal': ['Maize', 'Wheat', 'Rice', 'Sorghum', 'Millet', 'Barley', 'Oats', 'Teff'],
    'Vegetable': ['Tomatoes', 'Onions', 'Cabbage', 'Kale', 'Spinach', 'Carrots', 'Broccoli', 'Lettuce', 'Peppers', 'Cauliflower'],
    'Fruit': ['Mangoes', 'Bananas', 'Oranges', 'Pineapples', 'Avocados', 'Papaya', 'Watermelon', 'Apples', 'Grapes', 'Lemons'],
    'Legume': ['Beans', 'Peas', 'Groundnuts', 'Soybeans', 'Lentils', 'Chickpeas', 'Cowpeas', 'Green Gram'],
    'Tuber': ['Potatoes', 'Cassava', 'Sweet Potatoes', 'Yams', 'Taro', 'Arrowroot'],
    'Oilseed': ['Sunflower', 'Sesame', 'Castor', 'Canola', 'Safflower'],
    'Fiber': ['Cotton', 'Sisal', 'Flax', 'Hemp', 'Jute'],
    'Beverage': ['Coffee', 'Tea', 'Cocoa'],
    'Spice': ['Chili', 'Ginger', 'Turmeric', 'Black Pepper', 'Cardamom', 'Cinnamon', 'Vanilla', 'Cloves'],
    'Other': ['Sugarcane', 'Tobacco', 'Fodder', 'Pasture Grass', 'Flowers']
};

function updateCropNames() {
    var type = document.getElementById('cropType').value;
    var cropSelect = document.getElementById('cropName');
    
    // Clear current options
    cropSelect.innerHTML = '<option value="">-- Select Crop --</option>';
    
    if (type && cropDatabase[type]) {
        cropDatabase[type].forEach(function(crop) {
            var option = document.createElement('option');
            option.value = crop;
            option.textContent = crop;
            cropSelect.appendChild(option);
        });
    }
    
    // Clear custom input when dropdown changes
    document.getElementById('cropNameCustom').value = '';
}

// When custom name is typed, clear dropdown selection
document.getElementById('cropNameCustom').addEventListener('input', function() {
    if (this.value) {
        document.getElementById('cropName').value = '';
    }
});

// When dropdown is selected, clear custom input
document.getElementById('cropName').addEventListener('change', function() {
    if (this.value) {
        document.getElementById('cropNameCustom').value = '';
    }
});

// Form submit - use custom name if dropdown is empty
document.querySelector('form').addEventListener('submit', function(e) {
    var cropDropdown = document.getElementById('cropName').value;
    var cropCustom = document.getElementById('cropNameCustom').value;
    
    // If custom name is entered, use it
    if (cropCustom) {
        // Create hidden input with custom name
        var hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'crop_name';
        hidden.value = cropCustom;
        this.appendChild(hidden);
    }
});
</script>

<?php include 'includes/footer.php'; ?>