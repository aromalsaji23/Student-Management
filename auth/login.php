<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (is_admin_logged_in()) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$csrf_token = generate_csrf_token();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body class="login-container">

<div class="login-card shadow">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Admin Login</h3>
        <p class="text-muted small">Sign in to manage your students</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small" role="alert">
            <?php echo e($error); ?>
        </div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        
        <div class="mb-3">
            <label for="username" class="form-label small fw-bold">Username</label>
            <input type="text" class="form-control form-control-lg fs-6" id="username" name="username" placeholder="Enter username" required>
        </div>
        
        <div class="mb-4">
            <label for="password" class="form-label small fw-bold">Password</label>
            <input type="password" class="form-control form-control-lg fs-6" id="password" name="password" placeholder="Enter password" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
            Sign In
        </button>
    </form>
    
    <div class="text-center mt-4 text-muted small">
        <p>&copy; 2026 Student Management System</p>
    </div>
</div>

</body>
</html>
