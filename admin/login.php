<?php
// admin/login.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        die("Security violation: Invalid CSRF token");
    }
    $username = $db->sanitize($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username =?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
            
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid credentials";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access | <?= htmlspecialchars(SITE_NAME) ?></title>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top right, rgba(20, 184, 166, 0.1), transparent),
                        radial-gradient(circle at bottom left, rgba(148, 87, 235, 0.1), transparent),
                        var(--bg-dark);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 3rem;
            position: relative;
            z-index: 10;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .login-header i {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        .error-msg {
            background: rgba(255, 152, 90, 0.1);
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            text-align: center;
        }
        .back-to-site {
            display: block;
            text-align: center;
            margin-top: 2rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .back-to-site:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="login-card glass animate-in">
        <div class="login-header">
            <i class="fas fa-shield-halved"></i>
            <h2 style="font-weight: 800; letter-spacing: -1px;">Admin <span style="color: var(--primary);">Portal</span></h2>
            <p style="color: var(--text-muted);">Secure access for administrators</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-msg animate-in">
                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="contact-form">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="form-group">
                <label style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem; display: block;">Username</label>
                <input type="text" name="username" placeholder="Enter username" required autofocus>
            </div>
            <div class="form-group">
                <label style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.5rem; display: block;">Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" style="margin-top: 1rem;">
                Sign In <i class="fas fa-sign-in-alt ms-2"></i>
            </button>
        </form>

        <a href="../index.php" class="back-to-site">
            <i class="fas fa-arrow-left me-1"></i> Back to public site
        </a>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/animations.js"></script>
</body>
</html>
