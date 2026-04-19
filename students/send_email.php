<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

// Protect page
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch student data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found.");
}

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress($student['email'], $student['name']);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Student Marks Report';
    $mail->Body    = "
        <h3>Hello " . e($student['name']) . ",</h3>
        <p>Your marks is <strong>" . $student['marks'] . "</strong>.</p>
        <p>Best regards,<br>Admin Team</p>
    ";

    $mail->send();
    $_SESSION['success_msg'] = "Email sent successfully to " . $student['email'];
} catch (Exception $e) {
    $_SESSION['error_msg'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

header("Location: index.php");
exit;
?>
