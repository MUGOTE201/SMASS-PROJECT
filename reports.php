<?php
$page_title = "Reports";
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/auth_check.php';
include 'includes/header.php';

// Summary data
$res1 = mysqli_query($conn, "SELECT COUNT(*) as c FROM farmer");
$row1 = mysqli_fetch_assoc($res1);
$totalFarmers = $row1['c'];

$res2 = mysqli_query($conn, "SELECT COUNT(*) as c FROM land");
$row2 = mysqli_fetch_assoc($res2);
$totalLands = $row2['c'];

$res3 = mysqli_query($conn, "SELECT COUNT(*) as c FROM crop");
$row3 = mysqli_fetch_assoc($res3);
$totalCrops = $row3['c'];

$res4 = mysqli_query($conn, "SELECT COUNT(*) as c FROM sensor_data");
$row4 = mysqli_fetch_assoc($res4);
$totalSensors = $row4['c'];

$res5 = mysqli_query($conn, "SELECT COUNT(*) as c FROM irrigation_data");
$row5 = mysqli_fetch_assoc($res5);
$totalIrrigation = $row5['c'];

$res6 = mysqli_query($conn, "SELECT SUM(CAST(REPLACE(water_volume,'L','') AS UNSIGNED)) as total FROM irrigation_data");
$row6 = mysqli_fetch_assoc($res6);
$totalWater = $row6['total'];

$res7 = mysqli_query($conn, "SELECT AVG(Temperature) as avg FROM weather_data");
$row7 = mysqli_fetch_assoc($res7);
$avgTemp = $row7['avg'];

// Crop summary
$cropSummary = mysqli_query($conn, "SELECT crop_type, COUNT(*) as count FROM crop GROUP BY crop_type");

// Irrigation by land
$irrigationByLand = mysqli_query($conn, "SELECT l.Land_location, COUNT(*) as count FROM irrigation_data i LEFT JOIN land l ON i.Land_id = l.Land_id GROUP BY i.Land_id");
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between">
            <h4>System Reports</h4>
            <div>
                <button class="btn btn-success" onclick="exportToExcel()"><i class="bi bi-download"></i> Export Report</button>
                <button class="btn btn-secondary" onclick="printTable()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center"><div class="card-body"><h6>Total Farmers</h6><h2><?php echo $totalFarmers; ?></h2></div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center"><div class="card-body"><h6>Total Lands</h6><h2><?php echo $totalLands; ?></h2></div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center"><div class="card-body"><h6>Total Crops</h6><h2><?php echo $totalCrops; ?></h2></div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-center"><div class="card-body"><h6>Avg Temperature</h6><h2><?php echo number_format($avgTemp,1); ?>°C</h2></div></div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Crop Distribution</div>
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Crop Type</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php while($c = mysqli_fetch_assoc($cropSummary)): ?>
                            <tr><td><?php echo $c['crop_type']; ?></td><td><?php echo $c['count']; ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Irrigation Summary</div>
            <div class="card-body">
                <table class="table">
                    <thead><tr><th>Land</th><th>Times Irrigated</th></tr></thead>
                    <tbody>
                        <?php while($ir = mysqli_fetch_assoc($irrigationByLand)): ?>
                            <tr><td><?php echo isset($ir['Land_location']) ? $ir['Land_location'] : 'N/A'; ?></td><td><?php echo $ir['count']; ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>