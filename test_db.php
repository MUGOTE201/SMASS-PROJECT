<?php
include 'config/database.php';

echo "<h2>Database Test</h2>";

// Test connection
if ($conn) {
    echo "<p style='color:green'>✅ Database connected!</p>";
} else {
    echo "<p style='color:red'>❌ Connection failed!</p>";
}

// Test if users table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color:green'>✅ Users table exists!</p>";
    
    // Show users
    $users = mysqli_query($conn, "SELECT * FROM users");
    echo "<h3>Users List:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th></tr>";
    while($user = mysqli_fetch_assoc($users)) {
        echo "<tr>";
        echo "<td>{$user['user_id']}</td>";
        echo "<td>{$user['username']}</td>";
        echo "<td>{$user['full_name']}</td>";
        echo "<td>{$user['role']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>❌ Users table does NOT exist!</p>";
    echo "<p>Run this SQL to create it:</p>";
    echo "<pre style='background:#f4f4f4; padding:10px;'>
CREATE TABLE users (
    user_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200),
    role ENUM('admin','farmer','agronomist','viewer') NOT NULL DEFAULT 'viewer',
    farmer_id INT(11),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, full_name, role) VALUES
('admin', MD5('123456'), 'System Administrator', 'admin'),
('farmer1', MD5('123456'), 'John Farmer', 'farmer'),
('agronomist1', MD5('123456'), 'Dr. Sarah Green', 'agronomist'),
('viewer1', MD5('123456'), 'Guest Viewer', 'viewer');
</pre>";
}
?>
