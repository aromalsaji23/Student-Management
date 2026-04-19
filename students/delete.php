<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Protect page
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Student deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Error deleting student: " . $e->getMessage();
    }
}

header("Location: index.php");
exit;
?>
