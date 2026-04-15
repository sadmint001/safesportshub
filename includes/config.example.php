<?php
// includes/config.example.php
// RENAME THIS FILE TO 'config.php' AND FILL IN YOUR CREDENTIALS

define('SITE_NAME', 'SafeSportsHub');
define('BASE_URL', 'http://localhost:8000'); // Adjust for production

$servername   = "localhost";
$dbUsername   = "root"; // your database user
$dbPassword   = ""; // your database password
$dbName       = "sports_db";

// Create a connection
$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define constants for Database class
define('DB_HOST', $servername);
define('DB_USER', $dbUsername);
define('DB_PASS', $dbPassword);
define('DB_NAME', $dbName);
?>
