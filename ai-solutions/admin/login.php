<?php
// ============================================================
// admin/login.php - Admin Login Page
// ============================================================

// Start session to manage login state
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// Include database connection (path adjusted for admin subfolder)
include '../includes/db.php';

$error = "";

// ---- Process Login Form Submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // Fetch admin record from database
        $stmt = $conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();

        // Verify password using password_verify() (works with bcrypt hashes)
        if ($admin && password_verify($password, $admin['password'])) {
            // Login successful - set session variables
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $admin['username'];
            $_SESSION['admin_id']        = $admin['id'];

            // Redirect to dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Invalid username or password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | AI Solutions</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- Admin Login Page -->
<div class="admin-login-page">
    <div class="login-card">

        <!-- Logo -->
        <div class="logo"><i class="bi bi-cpu-fill"></i>AI<span>Solutions</span></div>
        <p class="subtitle">Admin Panel — Sign in to continue</p>

        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="alert-error-custom"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-submit">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>

        <!-- Back to Site -->
        <p class="text-center mt-4" style="font-size:0.88rem;">
            <a href="../index.php" style="color:var(--text-muted);">
                <i class="bi bi-arrow-left me-1"></i>Back to Website
            </a>
        </p>

        <!-- Default credentials hint for development -->
        <div style="background:#f4f7fb;border-radius:8px;padding:12px;margin-top:16px;font-size:0.82rem;color:var(--text-muted);text-align:center;">
            <strong>Default:</strong> username: <code>admin</code> &nbsp;|&nbsp; password: <code>password</code><br>
            <em>(Remove this hint in production)</em>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
