<?php
/**
 * Application Constants and SMTP Configuration
 */

// Application URL
define('BASE_URL', 'http://localhost:8000');

// SMTP Settings (Update these with your actual credentials)
define('SMTP_HOST', 'smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_FROM_EMAIL', 'admin@studentmanagement.com');
define('SMTP_FROM_NAME', 'Student Admin');

// Pagination
define('PER_PAGE', 10);

// CSRF Token Life (optional)
define('CSRF_TOKEN_SECRET', 'a_very_secret_key_123');
?>
