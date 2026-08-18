<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = getCurrentUser();
$current_page = basename($_SERVER['PHP_SELF']);

// Define access levels
$admin_only = array('iot_simulator.php', 'users.php');
$admin_agronomist = array('farmers.php', 'lands.php', 'crops.php');
$admin_farmer = array('actuators.php', 'irrigation.php');
$all_users = array('dashboard.php', 'sensors.php', 'weather.php', 'soil.php', 'alerts.php', 'recommendations.php');

// Check permissions
if (in_array($current_page, $admin_only) && $user['role'] != 'admin') {
    header("Location: dashboard.php?error=access_denied");
    exit();
}

if (in_array($current_page, $admin_agronomist)) {
    if ($user['role'] != 'admin' && $user['role'] != 'agronomist') {
        header("Location: dashboard.php?error=access_denied");
        exit();
    }
}

if (in_array($current_page, $admin_farmer)) {
    if ($user['role'] != 'admin' && $user['role'] != 'farmer') {
        header("Location: dashboard.php?error=access_denied");
        exit();
    }
}

// Define who can ADD/EDIT/DELETE
$can_manage = ($user['role'] == 'admin' || $user['role'] == 'agronomist');
$can_control = ($user['role'] == 'admin' || $user['role'] == 'farmer');
$can_view_only = ($user['role'] == 'viewer');
?>