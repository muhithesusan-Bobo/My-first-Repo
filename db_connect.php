<?php
// Database connection for SokoGo

$servername = "localhost";   // Server name (default for XAMPP)
$username   = "root";        // Default username for XAMPP
$password   = "";            // Default password is empty
$database   = "sokogo_db";   // The database name you created in phpMyAdmin

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // Optional: You can uncomment this to confirm connection
    // echo "Database connected successfully";
}
?>