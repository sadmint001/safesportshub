<?php
// admin/edit_product.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();

try {
    if (!isset($_SESSION['admin_logged_in'])) {
        throw new Exception("Not authorized", 403);
    }

    require_once realpath(__DIR__ . '/../includes/db_connect.php');
    require_once realpath(__DIR__ . '/../includes/auth.php');
    require_once realpath(__DIR__ . '/../includes/functions.php');

    $db = Database::getInstance();
    $conn = $db->getConnection();
    $product = ['id' => 0, 'name' => '', 'description' => '', 'price' => 0, 'image' => ''];

    // Handle GET request - load product data
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
        $product_id = (int)$_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        
        if (!$product) {
            throw new Exception("Product not found", 404);
        }
    }

    // Handle POST request - update product
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        
        if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
            throw new Exception("Security violation: Invalid CSRF token", 403);
        }

        if (!isset($_POST['product_id'])) {
            throw new Exception("Product ID missing", 400);
        }

        $product_id = (int)$_POST['product_id'];
        $required = ['product_name', 'product_description', 'product_price', 'product_category'];
        
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("All fields are required", 400);
            }
        }

        // Get existing product data
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $existing_product = $result->fetch_assoc();

        // Process data
        $name = $db->sanitize($_POST['product_name']);
        $description = $db->sanitize($_POST['product_description']);
        $category = $db->sanitize($_POST['product_category']);
        $price = floatval($_POST['product_price']);
        $stock = isset($_POST['product_stock']) ? intval($_POST['product_stock']) : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $image_name = $existing_product['image'];

        // Handle image upload
        if (!empty($_FILES['product_image']['name'])) {
            $target_dir = "../assets/images/products/";
            $image_name = basename($_FILES['product_image']['name']);
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($imageFileType, $allowed_types)) {
                throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed", 400);
            }

            if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
                throw new Exception("Failed to upload image", 500);
            }
        }

        // Update database
        $stmt = $conn->prepare("UPDATE products SET 
            name = ?, 
            category = ?,
            image = ?, 
            description = ?, 
            price = ?,
            stock = ?,
            is_active = ?
            WHERE id = ?");

        $stmt->bind_param("ssssdiii", $name, $category, $image_name, $description, $price, $stock, $is_active, $product_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Database error: " . $conn->error, 500);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully!'
        ]);
        exit();
    }

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        die(json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]));
    } else {
        die("Error: " . $e->getMessage());
    }
} finally {
    ob_end_flush();
}
?>
<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item | <?= htmlspecialchars(SITE_NAME) ?></title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .edit-card {
            width: 100%;
            max-width: 800px;
            padding: 3rem;
        }
        .product-preview-container {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
            margin-bottom: 2rem;
        }
        .current-image {
            width: 200px;
            height: 200px;
            border-radius: 15px;
            object-fit: cover;
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .form-info {
            flex: 1;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            margin-bottom: 2rem;
            transition: var(--transition);
        }
        .back-link:hover {
            color: var(--primary);
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <div class="edit-card glass animate-in">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left me-2"></i> Back to Console
        </a>

        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h1 style="font-weight: 800; letter-spacing: -2px; margin: 0;">Edit Product</h1>
                <p style="color: var(--text-muted); margin: 0;">Update details for <strong><?= htmlspecialchars($product['name']) ?></strong></p>
            </div>
            <i class="fas fa-pen-nib fa-2x" style="color: var(--primary); opacity: 0.5;"></i>
        </div>

        <div class="product-preview-container">
            <img src="../assets/images/products/<?= htmlspecialchars($product['image']) ?>" 
                 class="current-image"
                 alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="form-info">
                <form id="edit-product-form" class="contact-form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="form-group mb-4">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Product Name</label>
                        <input type="text" name="product_name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Price (KES)</label>
                            <input type="number" name="product_price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Category</label>
                            <input type="text" name="product_category" list="edit_categories_list" value="<?= htmlspecialchars($product['category'] ?? 'General') ?>" required>
                            <datalist id="edit_categories_list">
                                <option value="Accessories">
                                <option value="Footwear">
                                <option value="Training Gear">
                                <option value="Apparel">
                                <option value="Nutrition">
                            </datalist>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Stock Quantity</label>
                            <input type="number" name="product_stock" min="0" value="<?= htmlspecialchars($product['stock'] ?? 0) ?>" required>
                        </div>
                        <div class="col-md-6 mb-4 d-flex align-items-center">
                            <label style="display: flex; align-items: center; gap: 0.5rem; color: white; cursor: pointer; margin-top: 1.5rem;">
                                <input type="checkbox" name="is_active" value="1" <?= (!isset($product['is_active']) || $product['is_active']) ? 'checked' : '' ?> style="width: auto; margin: 0;">
                                Product is Visible
                            </label>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Change Image (optional)</label>
                        <input type="file" name="product_image" accept="image/*">
                    </div>

                    <div class="form-group mb-4">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Description</label>
                        <textarea name="product_description" rows="5" required><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>

                    <button type="submit">
                        Save Changes <i class="fas fa-check-circle ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('edit-product-form');
        const submitBtn = form.querySelector('button[type="submit"]');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            try {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

                const formData = new FormData(form);
                const response = await fetch('edit_product.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    alert(data.message);
                    window.location.href = 'dashboard.php';
                } else {
                    alert(`Error: ${data.error || 'Update failed'}`);
                }
            } catch (error) {
                alert('Network error - check console for details');
                console.error(error);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Save Changes <i class="fas fa-check-circle ms-2"></i>';
            }
        });
    });
    </script>
    <script src="../assets/js/animations.js"></script>
</body>
</html>