<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Not authorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit();
}

if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit();
}

if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'error' => 'Product ID missing']);
    exit();
}

$product_id = (int)$_POST['product_id'];

$db = new Database();
$conn = $db->getConnection();

// First, retrieve the image filename to delete the image file
$image_stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$image_stmt->bind_param("i", $product_id);
$image_stmt->execute();
$image_result = $image_stmt->get_result();

if ($image_result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Product not found']);
    exit();
}

$image_row = $image_result->fetch_assoc();
$image_path = "../assets/images/products/" . $image_row['image'];

// Delete product from the database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);

if ($stmt->execute()) {
    // Delete the image file from the server
    if (file_exists($image_path)) {
        unlink($image_path);
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete product']);
}

$stmt->close();
$conn->close();
?>
