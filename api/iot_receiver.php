<?php
include '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $device_id = isset($_POST['device_id']) ? $_POST['device_id'] : 'UNKNOWN';
    $sensor_type = isset($_POST['sensor_type']) ? $_POST['sensor_type'] : '';
    $value = isset($_POST['value']) ? $_POST['value'] : 0;
    $land_id = isset($_POST['land_id']) ? $_POST['land_id'] : 1;
    $timestamp = date('Y-m-d H:i:s');
    
    // Save sensor reading
    mysqli_query($conn, "INSERT INTO sensor_data (sensor_name, sensor_readings, land_id) VALUES ('$sensor_type ($device_id)', '$value', '$land_id')");
    
    // Auto-alert for extreme values
    if ($sensor_type == 'temperature' && $value > 35) {
        mysqli_query($conn, "INSERT INTO alert (alert_type, Land_id) VALUES ('High Temperature: {$value}°C from $device_id', '$land_id')");
    }
    if ($sensor_type == 'soil_moisture' && $value < 30) {
        mysqli_query($conn, "INSERT INTO irrigation_data (pump_status, water_volume, time_stamp, Land_id) VALUES ('ON', '50L', '$timestamp', '$land_id')");
        mysqli_query($conn, "INSERT INTO alert (alert_type, Land_id) VALUES ('Auto Irrigation: Low Moisture from $device_id', '$land_id')");
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Data received']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'POST required']);
}
?>