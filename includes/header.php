<?php
include_once 'config/database.php';


$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Smart Agriculture System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #2d6a4f;
            --secondary: #52b788;
            --dark: #1b4332;
            --light: #f0f9f4;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: #f0f9f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: #1b4332;
            height: 100vh;
            position: fixed;
            width: 250px;
            padding: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 20px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            flex-shrink: 0;
        }
        
        .sidebar-header i {
            font-size: 2.5rem;
            color: #52b788;
        }
        
        .sidebar-header h5 {
            color: white;
            margin-top: 8px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .sidebar-header small {
            color: #95d5b2;
            font-size: 0.75rem;
        }
        
        .sidebar-menu {
            padding: 10px 0;
            overflow-y: auto;
            overflow-x: hidden;
            flex: 1;
        }
        
        /* Custom scrollbar */
        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar-menu::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #52b788;
            border-radius: 10px;
        }
        
        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: #74c69d;
        }
        
        .sidebar-menu .nav-link {
            color: #d8f3dc !important;
            padding: 10px 25px;
            margin: 2px 10px;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .sidebar-menu .nav-link i {
            margin-right: 12px;
            width: 20px;
            font-size: 1rem;
        }
        
        .sidebar-menu .nav-link:hover {
            background-color: #2d6a4f;
            color: white !important;
        }
        
        .sidebar-menu .nav-link.active {
            background-color: #52b788;
            color: white !important;
            font-weight: 600;
        }
        
        .menu-title {
            color: #74c69d;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 20px 25px 8px;
            font-weight: 600;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 25px;
            min-height: 100vh;
        }
        
        .top-bar {
            background: white;
            padding: 12px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h4 {
            margin: 0;
            color: #1b4332;
            font-weight: 600;
        }
        
        .user-badge {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .badge-role {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            color: white;
            font-weight: 500;
        }
        
        .badge-admin { background: #dc3545; }
        .badge-farmer { background: #198754; }
        .badge-agronomist { background: #0d6efd; }
        .badge-viewer { background: #6c757d; }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            background: white;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .btn-logout {
            color: #dc3545;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .btn-logout:hover {
            color: #bb2d3b;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-leaf"></i>
            <h5>SmartAgri IoT</h5>
            <?php if(isset($_SESSION['user_id'])): ?>
            <small>Welcome, <?php echo $user['full_name']; ?></small>
            <br>
            <span class="badge-role badge-<?php echo $user['role']; ?>" style="display: inline-block; margin-top: 5px;">
                <?php echo ucfirst($user['role']); ?>
            </span>
            <?php endif; ?>
        </div>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <div class="sidebar-menu">
            <?php 
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            
            <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <?php if($user['role'] == 'admin' || $user['role'] == 'agronomist'): ?>
            <div class="menu-title">Management</div>
            <a class="nav-link <?php echo ($current_page == 'farmers.php') ? 'active' : ''; ?>" href="farmers.php">
                <i class="bi bi-people"></i> Farmers
            </a>
            <a class="nav-link <?php echo ($current_page == 'lands.php') ? 'active' : ''; ?>" href="lands.php">
                <i class="bi bi-map"></i> Lands
            </a>
            <a class="nav-link <?php echo ($current_page == 'crops.php') ? 'active' : ''; ?>" href="crops.php">
                <i class="bi bi-flower1"></i> Crops
            </a>
            <?php endif; ?>
            
            <div class="menu-title">Monitoring</div>
            <a class="nav-link <?php echo ($current_page == 'sensors.php') ? 'active' : ''; ?>" href="sensors.php">
                <i class="bi bi-cpu"></i> Sensors
            </a>
            <a class="nav-link <?php echo ($current_page == 'weather.php') ? 'active' : ''; ?>" href="weather.php">
                <i class="bi bi-cloud-sun"></i> Weather
            </a>
            <a class="nav-link <?php echo ($current_page == 'soil.php') ? 'active' : ''; ?>" href="soil.php">
                <i class="bi bi-droplet"></i> Soil
            </a>
            
            <?php if($user['role'] == 'admin' || $user['role'] == 'farmer'): ?>
            <div class="menu-title">Control</div>
            <a class="nav-link <?php echo ($current_page == 'actuators.php') ? 'active' : ''; ?>" href="actuators.php">
                <i class="bi bi-gear"></i> Actuators
            </a>
            <a class="nav-link <?php echo ($current_page == 'irrigation.php') ? 'active' : ''; ?>" href="irrigation.php">
                <i class="bi bi-droplet-fill"></i> Irrigation
            </a>
            <?php endif; ?>
            
            <div class="menu-title">Info</div>
            <a class="nav-link <?php echo ($current_page == 'alerts.php') ? 'active' : ''; ?>" href="alerts.php">
                <i class="bi bi-bell"></i> Alerts
            </a>
            <a class="nav-link <?php echo ($current_page == 'recommendations.php') ? 'active' : ''; ?>" href="recommendations.php">
                <i class="bi bi-lightbulb"></i> Recommendations
            </a>

            
<div class="menu-title">Tools</div>
<a class="nav-link <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>" href="reports.php">
                <i class="bi bi-bell"></i> Reports
            </a>
            <a class="nav-link <?php echo ($current_page == 'backup.php') ? 'active' : ''; ?>" href="backup.php">
                <i class="bi bi-bell"></i> Backup
            </a>
<!-- <a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>"><i class="bi bi-file-earmark-bar-graph"></i> <span>Reports</span></a>
<a href="backup.php" class="<?php echo $current_page == 'backup.php' ? 'active' : ''; ?>"><i class="bi bi-download"></i> <span>Backup</span></a> -->
            
            <?php if($user['role'] == 'admin'): ?>
            <div class="menu-title">Admin</div>
            <a class="nav-link <?php echo ($current_page == 'iot_simulator.php') ? 'active' : ''; ?>" href="iot_simulator.php">
                <i class="bi bi-robot"></i> IoT Simulator
            </a>
            <a class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>" href="users.php">
                <i class="bi bi-people-fill"></i> Users
            </a>
            <?php endif; ?>
            
            <div class="menu-title">Account</div>
            <a class="nav-link" href="logout.php" style="color: #ff6b6b !important;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h4><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h4>
            <div class="user-badge">
                <span style="color: #6c757d;"><?php echo date('F j, Y'); ?></span>
                <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <?php endif; ?>
            </div>
        </div>