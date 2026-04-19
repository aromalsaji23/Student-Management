<?php
/**
 * Helper Functions for Security and Validation
 */

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output for XSS protection
 */
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if Admin is Logged In
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect to Login if Not Authenticated
 */
function require_admin() {
    if (!is_admin_logged_in()) {
        header("Location: " . BASE_URL . "/auth/login.php");
        exit;
    }
}

/**
 * Server-side Validation for Student Data
 */
function validate_student($data) {
    $errors = [];

    // Name validation
    if (empty($data['name'])) {
        $errors['name'] = "Name is required.";
    }

    // Email validation
    if (empty($data['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Phone validation
    if (empty($data['phone'])) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9\-\+\s]{10,15}$/", $data['phone'])) {
        $errors['phone'] = "Invalid phone number.";
    }

    // Marks validation
    if (empty($data['marks']) && $data['marks'] !== '0') {
        $errors['marks'] = "Marks are required.";
    } elseif (!is_numeric($data['marks']) || $data['marks'] < 0 || $data['marks'] > 100) {
        $errors['marks'] = "Marks must be an integer between 0 and 100.";
    }

    return $errors;
}
?>
