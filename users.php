<?php
$page_title = "User Management";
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

// Only admin can access
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $role = $_POST['role'];
    
    mysqli_query($conn, "INSERT INTO users (username, password, full_name, role) VALUES ('$username', '$password', '$full_name', '$role')");
    echo '<div class="alert alert-success">User created successfully!</div>';
}

if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    if ($user_id != $_SESSION['user_id']) { // Can't delete yourself
        mysqli_query($conn, "DELETE FROM users WHERE user_id='$user_id'");
        echo '<div class="alert alert-danger">User deleted!</div>';
    }
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search users..." onkeyup="searchTable()">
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
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Add New User</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="farmer">Farmer</option>
                            <option value="agronomist">Agronomist</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Users List</h5>
                 <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Created</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($users)): 
                            $badge_class = ($user['role'] == 'admin') ? 'danger' : 
                                          (($user['role'] == 'farmer') ? 'success' : 
                                          (($user['role'] == 'agronomist') ? 'info' : 'secondary'));
                        ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo $user['username']; ?></td>
                            <td><?php echo $user['full_name']; ?></td>
                            <td><span class="badge bg-<?php echo $badge_class; ?>"><?php echo $user['role']; ?></span></td>
                            <td><?php echo $user['created_at']; ?></td>
                            <td>
                                <?php if($user['user_id'] != $_SESSION['user_id']): ?>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <button type="submit" name="delete_user" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">You</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>