<?php
// contact.php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$db = new Database();
$conn = $db->getConnection();

// Optionally, verify CSRF token if desired
// if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
//     die("Invalid CSRF token.");
// }

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$message = $conn->real_escape_string($_POST['message']);

$sql = "INSERT INTO contacts (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";
if ($conn->query($sql) === TRUE) {
    header("Location: index.php?msg=Your message has been sent successfully!");
    exit();
} else {
    die("Error: " . $conn->error);
}
?>
