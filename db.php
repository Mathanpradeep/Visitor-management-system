<?php
// Database Configuration
$host = "localhost";        // Database Server (usually localhost)
$user = "root";             // <-- ENTER YOUR MYSQL USERNAME HERE (Default for XAMPP is "root")
$pass = "";                 // <-- ENTER YOUR MYSQL PASSWORD HERE (Default for XAMPP is empty "")
$dbname = "visitor_management"; // Database Name

// Create Connection using mysqli
$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

