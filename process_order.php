<?php
// process_order.php
header('Content-Type: application/json');
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$cart_json = $_POST['cart'] ?? '[]';
$total = $_POST['total'] ?? 0;

if (empty($name) || empty($email) || empty($phone) || empty($cart_json)) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$cart = json_decode($cart_json, true);
if (empty($cart)) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

try {
    $conn = Database::getInstance()->getConnection();
    $conn->begin_transaction();

    // 1. Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, total_amount, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssd", $name, $email, $phone, $total);
    
    if (!$stmt->execute()) {
        throw new Exception("Error creating order: " . $stmt->error);
    }
    
    $order_id = $conn->insert_id;
    $stmt->close();

    // 2. Insert order items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($cart as $item) {
        $p_id = $item['id'];
        $qty = $item['quantity'];
        $price = $item['price'];
        $subtotal = $price * $qty;
        
        $stmt_item->bind_param("iiidd", $order_id, $p_id, $qty, $price, $subtotal);
        if (!$stmt_item->execute()) {
            throw new Exception("Error saving order item: " . $stmt_item->error);
        }
    }
    
    $stmt_item->close();
    $conn->commit();

    echo json_encode(['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order_id]);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'System error: ' . $e->getMessage()]);
}
?>
