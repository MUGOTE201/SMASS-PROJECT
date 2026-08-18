<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "iot_agriculture";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check user role
function checkRole($allowed_roles) {
    if (!isLoggedIn()) {
        return false;
    }
    return in_array($_SESSION['role'], $allowed_roles);
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to get current user info
function getCurrentUser() {
    return array(
        'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
        'username' => isset($_SESSION['username']) ? $_SESSION['username'] : null,
        'full_name' => isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null,
        'role' => isset($_SESSION['role']) ? $_SESSION['role'] : null,
        'farmer_id' => isset($_SESSION['farmer_id']) ? $_SESSION['farmer_id'] : null
    );
}
?>