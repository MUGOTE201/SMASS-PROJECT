<?php
$page_title = "Database Backup";
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get all tables
$tables = array();

$result = mysqli_query($conn, "SHOW TABLES");
while($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

$sql = "-- SmartAgri IoT Database Backup\n";
$sql .= "-- Date: " . date('Y-m-d H:i:s') . "\n\n";

foreach($tables as $table) {
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    
    // Create table structure
    $create = mysqli_fetch_row(mysqli_query($conn, "SHOW CREATE TABLE `$table`"));
    $sql .= $create[1] . ";\n\n";
    
    // Insert data
    $data = mysqli_query($conn, "SELECT * FROM `$table`");
    while($row = mysqli_fetch_assoc($data)) {
        $values = array();
        foreach($row as $v) {
            if ($v !== null) {
                $values[] = "'" . mysqli_real_escape_string($conn, $v) . "'";
            } else {
                $values[] = "NULL";
            }
        }
        $sql .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
    }

}

// Download
header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="backup_' . date('Y-m-d') . '.sql"');
echo $sql;
exit();
?>