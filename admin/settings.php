<?php
// admin/settings.php
session_start();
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

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
} catch (RuntimeException $e) {
    die("Database connection error: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
            throw new Exception("Security violation: Invalid CSRF token");
        }

        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            throw new Exception("New passwords do not match");
        }

        if (strlen($new_password) < 8) {
            throw new Exception("Password must be at least 8 characters long");
        }

        // Fetch current password hash
        $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['admin_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if (!$admin || !password_verify($current_password, $admin['password'])) {
            throw new Exception("Current password is incorrect");
        }

        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update_stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $hashed_password, $_SESSION['admin_id']);
        
        if ($update_stmt->execute()) {
            $success = "Password updated successfully!";
        } else {
            throw new Exception("Failed to update password");
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Fetch admin details for display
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
    <title>Settings | <?= htmlspecialchars(SITE_NAME) ?></title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .settings-card {
            width: 100%;
            max-width: 500px;
            padding: 3rem;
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
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.9rem;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }
        .alert-success { background: rgba(20, 184, 166, 0.1); color: var(--secondary); border-color: var(--secondary); }
        .alert-error { background: rgba(255, 152, 90, 0.1); color: var(--accent); border-color: var(--accent); }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar glass">
            <div class="mb-5 text-center">
                <img src="../assets/images/logo.png" alt="Logo" style="height: 40px; filter: drop-shadow(0 0 5px var(--primary));">
                <h4 class="mt-3" style="font-weight: 800; font-size: 1rem;">ADMIN <span style="color: var(--primary);">CONSOL</span></h4>
            </div>
            <nav>
                <a href="dashboard.php" class="nav-item-admin">
                    <i class="fas fa-box"></i> Inventory
                </a>
                <a href="dashboard.php#contacts" class="nav-item-admin">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="settings.php" class="nav-item-admin active">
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
            <div class="settings-card glass animate-in">
                <div class="mb-5 text-center">
                    <i class="fas fa-key fa-3x mb-3" style="color: var(--primary);"></i>
                    <h2 style="font-weight: 800; letter-spacing: -2px;">Security Settings</h2>
                    <p style="color: var(--text-muted);">Change your administrator password</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error animate-in">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success animate-in">
                        <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="settings.php" class="contact-form">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="form-group">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Current Password</label>
                        <input type="password" name="current_password" placeholder="Enter current password" required>
                    </div>

                    <div class="form-group">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">New Password</label>
                        <input type="password" name="new_password" placeholder="Min. 8 characters" required>
                    </div>

                    <div class="form-group">
                        <label style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block;">Confirm New Password</label>
                        <input type="password" name="confirm_password" placeholder="Repeat new password" required>
                    </div>

                    <button type="submit" style="margin-top: 1rem;">
                        Update Security Key <i class="fas fa-shield-alt ms-2"></i>
                    </button>
                </form>

                <p class="text-center mt-4" style="font-size: 0.8rem; color: var(--text-muted);">
                    User: <strong><?= $admin_name ?></strong>
                </p>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/animations.js"></script>
</body>
</html>
