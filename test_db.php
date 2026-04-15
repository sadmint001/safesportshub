<?php
// test_db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug: Confirm the script starts
echo "Test DB script started...<br>";
flush();

$servername = "localhost";
$username = "admin"; // Adjust if you use a different user for testing
$password = "admin123";     // Adjust accordingly (default XAMPP usually has an empty password)
$dbname = "sports_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connection successful!<br>";
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Debug: Check if query ran
if (!$result) {
    die("Query failed: " . $conn->error);
}

if ($result->num_rows > 0) {
    echo "<h2>Products:</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "<p>" . htmlspecialchars($row['name']) . " - $" . number_format($row['price'], 2) . "</p>";
    }
} else {
    echo "No products found.";
}

$conn->close();

// Final flush to ensure output is sent
flush();
?>
