<?php require_once __DIR__ . '/../config/app.php'; ?>
<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body class="bg-light">

<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar" class="bg-dark text-white">
        <div class="sidebar-header p-4">
            <h4 class="m-0"><i class="fas fa-user-graduate me-2"></i>SMS Admin</h4>
        </div>

        <ul class="list-unstyled components p-3">
            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' && dirname($_SERVER['PHP_SELF']) == '/student-management') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/index.php" class="nav-link p-3 mb-2 rounded transition">
                    <i class="fas fa-th-large me-2"></i> Dashboard
                </a>
            </li>
            <li class="<?php echo (strpos($_SERVER['PHP_SELF'], 'students/') !== false) ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/students/index.php" class="nav-link p-3 mb-2 rounded transition">
                    <i class="fas fa-users me-2"></i> Students
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="nav-link p-3 mb-2 rounded transition text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm">
            <div class="container-fluid p-0">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-dark border-0">
                    <i class="fas fa-align-left"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 text-muted">Welcome, <strong>Admin</strong></span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0D6EFD&color=fff" class="rounded-circle shadow-sm" width="35" height="35" alt="Avatar">
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
