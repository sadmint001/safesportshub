<?php
// admin/dashboard.php
session_start();
// Handle logout request
if (isset($_GET['logout'])) {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);


if (isset($_GET['logout'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Get database connection using singleton pattern
try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
} catch (RuntimeException $e) {
    die("Database connection error: " . $e->getMessage());
}

// Handle AJAX product submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    header('Content-Type: application/json');
    $response = ['success' => false];

    try {
        if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
            throw new Exception("Security violation: Invalid CSRF token");
        }

        // Validate required fields
        $required = ['product_name', 'product_description', 'product_price', 'product_category'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("All fields are required");
            }
        }

        // Check for duplicate product
        $name = $db->sanitize($_POST['product_name']);
        $check_stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            throw new Exception("A product with this name already exists.");
        }

        // Validate image upload
        if (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Please select a valid image file");
        }

        // Process image
        $target_dir = "../assets/images/products/";
        $image_name = basename($_FILES['product_image']['name']);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed");
        }

        if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
            throw new Exception("Failed to upload image");
        }

        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (name, category, image, description, price, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $category = $db->sanitize($_POST['product_category']);
        $description = $db->sanitize($_POST['product_description']);
        $price = floatval($_POST['product_price']);
        $stock = isset($_POST['product_stock']) ? intval($_POST['product_stock']) : 0;

        $stmt->bind_param("ssssdi", $name, $category, $image_name, $description, $price, $stock);
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Product added successfully!'
            ];
        } else {
            throw new Exception("Database error: " . $stmt->error);
        }
    } catch (Exception $e) {
        $response['error'] = $e->getMessage();
    }
    
    echo json_encode($response);
    exit();
}

// Fetch admin details
$admin_name = "Administrator";
if (isset($_SESSION['admin_id'])) {
    $stmt = $conn->prepare("SELECT username FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $admin_data = $stmt->get_result()->fetch_assoc();
    if ($admin_data) {
        $admin_name = htmlspecialchars($admin_data['username']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console | <?= htmlspecialchars(SITE_NAME) ?></title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-attachment: fixed;
            min-height: 100vh;
        }
        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            padding: 2rem;
            border-right: 1px solid var(--glass-border);
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .main-content {
            padding: 3rem;
            overflow-y: auto;
        }
        .nav-item-admin {
            display: flex;
            align-items: center;
            padding: 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            margin-bottom: 0.5rem;
        }
        .nav-item-admin:hover, .nav-item-admin.active {
            background: var(--glass-bg);
            color: var(--primary);
            border: 1px solid var(--glass-border);
        }
        .nav-item-admin i {
            margin-right: 1rem;
            font-size: 1.2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            padding: 1.5rem;
            text-align: center;
        }
        .stat-card h3 {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }
        .stat-card p {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .admin-table th {
            padding: 1rem 1.5rem;
            color: var(--text-muted);
            font-weight: 600;
            text-align: left;
            border-bottom: 1px solid var(--glass-border);
        }
        .admin-table td {
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.02);
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
        }
        .admin-table td:first-child {
            border-left: 1px solid var(--glass-border);
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
        .admin-table td:last-child {
            border-right: 1px solid var(--glass-border);
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        .admin-table tr:hover td {
            background: rgba(255, 255, 255, 0.05);
        }
        .action-btn {
            padding: 0.5rem;
            border-radius: 8px;
            border: 1px solid var(--glass-border);
            background: transparent;
            color: var(--text-muted);
            transition: var(--transition);
            cursor: pointer;
            margin-right: 0.5rem;
        }
        .action-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        .action-btn.delete:hover {
            color: var(--accent);
            border-color: var(--accent);
        }
        #message-container {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 2000;
        }
        .alert {
            padding: 1rem 2rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            margin-bottom: 1rem;
            border: 1px solid var(--glass-border);
            animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .alert-success { background: rgba(20, 184, 166, 0.15); color: var(--secondary); }
        .alert-danger { background: rgba(255, 152, 90, 0.15); color: var(--accent); }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = '<?= generate_csrf_token() ?>';
        const messageContainer = document.createElement('div');
        messageContainer.id = 'message-container';
        document.body.prepend(messageContainer);

        const showMessage = (type, text) => {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = text;
            messageContainer.appendChild(alert);
            setTimeout(() => alert.remove(), 5000);
        };

        const handleDelete = (endpoint, btnClass) => {
            document.querySelectorAll(btnClass).forEach(btn => {
                btn.addEventListener('click', async function() {
                    if (!confirm('Are you sure you want to delete this?')) return;
                    
                    try {
                        const id = this.dataset.id;
                        const response = await fetch(endpoint, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: new URLSearchParams({
                                [btnClass === '.delete-product' ? 'product_id' : 'contact_id']: id,
                                csrf_token: csrfToken
                            })
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.closest('tr').remove();
                            showMessage('success', 'Successfully removed');
                        } else {
                            showMessage('danger', data.error || 'Operation failed');
                        }
                    } catch (error) {
                        showMessage('danger', 'Network error');
                    }
                });
            });
        };

        const handleFormSubmit = () => {
            const form = document.querySelector('#product-form');
            if (!form) return;
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                try {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                    const formData = new FormData(form);
                    formData.append('add_product', '1');
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await response.json();
                    if (data.success) {
                        showMessage('success', data.message);
                        form.reset();
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showMessage('danger', data.error || 'Failed to add product');
                    }
                } catch (error) {
                    showMessage('danger', 'Network error');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-plus"></i> Add Product';
                }
            });
        };

        handleDelete('delete_product.php', '.delete-product');
        handleDelete('delete_contact.php', '.delete-contact');
        handleFormSubmit();
    });
    </script>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar glass">
            <div class="mb-5 text-center">
                <img src="../assets/images/logo.png" alt="Logo" style="height: 40px; filter: drop-shadow(0 0 5px var(--primary));">
                <h4 class="mt-3" style="font-weight: 800; font-size: 1rem;">ADMIN <span style="color: var(--primary);">CONSOL</span></h4>
            </div>
            <nav>
                <a href="#products" class="nav-item-admin active">
                    <i class="fas fa-box"></i> Inventory
                </a>
                <a href="#contacts" class="nav-item-admin">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="settings.php" class="nav-item-admin">
                    <i class="fas fa-cog"></i> Security
                </a>
                <a href="../index.php" class="nav-item-admin">
                    <i class="fas fa-eye"></i> View Site
                </a>
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--glass-border);">
                    <a href="?logout=true" class="nav-item-admin" style="color: var(--accent);">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </a>
                </div>
            </nav>
        </aside>

        <main class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 style="font-weight: 800; letter-spacing: -2px;">Dashboard</h1>
                    <p style="color: var(--text-muted);">Manage your products and customer inquiries.</p>
                </div>
                <div class="glass p-3 px-4 d-flex align-items-center">
                    <div class="me-3 text-end">
                        <p class="mb-0" style="font-size: 0.8rem; color: var(--text-muted);">Welcome back,</p>
                        <p class="mb-0 font-weight-bold"><?= $admin_name ?></p>
                    </div>
                    <i class="fas fa-user-circle fa-2x" style="color: var(--primary);"></i>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card glass">
                    <h3>Total Products</h3>
                    <p><?= $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0] ?></p>
                </div>
                <div class="stat-card glass">
                    <h3>New Inquiries</h3>
                    <p><?= $conn->query("SELECT COUNT(*) FROM contacts")->fetch_row()[0] ?></p>
                </div>
                <div class="stat-card glass">
                    <h3>Active Users</h3>
                    <p>1</p>
                </div>
            </div>

            <section id="products" class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 style="font-weight: 700;">Product Management</h2>
                    <button class="btn-premium" onclick="document.getElementById('product-form-container').scrollIntoView({behavior:'smooth'})" style="padding: 0.6rem 1.5rem; font-size: 0.8rem;">
                        <i class="fas fa-plus me-2"></i> New Product
                    </button>
                </div>

                <div class="glass p-4 mb-5" id="product-form-container">
                    <h4 class="mb-4">Add New Item</h4>
                    <form id="product-form" class="contact-form" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; color: var(--text-muted);">Product Name</label>
                                <input type="text" name="product_name" placeholder="e.g. Premium Karate Gi" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; color: var(--text-muted);">Price (KES)</label>
                                <input type="number" name="product_price" step="0.01" placeholder="e.g. 2500" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; color: var(--text-muted);">Category</label>
                                <input type="text" name="product_category" list="categories_list" placeholder="e.g. Training Gear" required>
                                <datalist id="categories_list">
                                    <option value="Accessories">
                                    <option value="Footwear">
                                    <option value="Training Gear">
                                    <option value="Apparel">
                                    <option value="Nutrition">
                                </datalist>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; color: var(--text-muted);">Initial Stock</label>
                                <input type="number" name="product_stock" min="0" value="10" placeholder="e.g. 10" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label style="font-size: 0.8rem; color: var(--text-muted);">Product Image</label>
                            <input type="file" name="product_image" accept="image/*" required>
                        </div>
                        <div class="mb-4">
                            <label style="font-size: 0.8rem; color: var(--text-muted);">Description</label>
                            <textarea name="product_description" rows="3" placeholder="Describe the product..." required></textarea>
                        </div>
                        <button type="submit">
                            Add to Inventory <i class="fas fa-plus ms-2"></i>
                        </button>
                    </form>
                </div>

                <div class="glass p-4">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Status / Stock</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
                            while ($product = $products->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/images/products/<?= htmlspecialchars($product['image']) ?>" 
                                                 style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; margin-right: 1rem; border: 1px solid var(--glass-border);">
                                            <div>
                                                <div style="font-weight: 600;"><?= htmlspecialchars($product['name']) ?></div>
                                                <div style="font-size: 0.75rem; color: var(--text-muted);"><i class="fas fa-tag me-1"></i> <?= htmlspecialchars($product['category'] ?? 'General') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span style="color: var(--accent); font-weight: 700;">KES <?= number_format($product['price'], 0) ?></span></td>
                                    <td>
                                        <?php if ($product['is_active']): ?>
                                            <span class="badge" style="background: rgba(20, 184, 166, 0.2); color: var(--secondary); margin-bottom: 0.3rem;">Active</span>
                                        <?php else: ?>
                                            <span class="badge" style="background: rgba(255, 255, 255, 0.1); color: var(--text-muted); margin-bottom: 0.3rem;"><i class="fas fa-eye-slash"></i> Hidden</span>
                                        <?php endif; ?>
                                        <br>
                                        <?php if ($product['stock'] > 10): ?>
                                            <span style="font-size: 0.8rem; color: var(--secondary);"><i class="fas fa-check-circle"></i> In Stock (<?= $product['stock'] ?>)</span>
                                        <?php elseif ($product['stock'] > 0): ?>
                                            <span style="font-size: 0.8rem; color: var(--accent);"><i class="fas fa-exclamation-triangle"></i> Low Stock (<?= $product['stock'] ?>)</span>
                                        <?php else: ?>
                                            <span style="font-size: 0.8rem; color: rgba(255, 100, 100, 0.9);"><i class="fas fa-times-circle"></i> Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="edit_product.php?id=<?= $product['id'] ?>" class="action-btn" title="Edit">
                                            <i class="fas fa-pen-to-square"></i>
                                        </a>
                                        <button class="action-btn delete delete-product" data-id="<?= $product['id'] ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="contacts">
                <div class="mb-4">
                    <h2 style="font-weight: 700;">Customer Inquiries</h2>
                </div>
                <div class="glass p-4">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Sender</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
                            while ($contact = $contacts->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;"><?= htmlspecialchars($contact['name']) ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($contact['email']) ?></div>
                                    </td>
                                    <td style="max-width: 400px; font-size: 0.9rem;"><?= htmlspecialchars($contact['message']) ?></td>
                                    <td style="font-size: 0.8rem; color: var(--text-muted);"><?= date('M j, H:i', strtotime($contact['created_at'])) ?></td>
                                    <td class="text-end">
                                        <a href="mailto:<?= htmlspecialchars($contact['email']) ?>" class="action-btn" title="Reply">
                                            <i class="fas fa-reply"></i>
                                        </a>
                                        <button class="action-btn delete delete-contact" data-id="<?= $contact['id'] ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/animations.js"></script>
</body>
</html>
