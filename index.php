<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Protect page
require_admin();

// Fetch statistics
try {
    // Total students
    $total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

    // Average marks
    $avg_marks = $pdo->query("SELECT AVG(marks) FROM students")->fetchColumn() ?: 0;

    // Highest marks
    $max_marks = $pdo->query("SELECT MAX(marks) FROM students")->fetchColumn() ?: 0;

    // Lowest marks
    $min_marks = $pdo->query("SELECT MIN(marks) FROM students")->fetchColumn() ?: 0;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="row g-4">
    <div class="col-12">
        <h2 class="fw-bold mb-4">Dashboard Overview</h2>
    </div>

    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="card p-4 stats-card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 small mb-1 fw-bold">TOTAL STUDENTS</h6>
                    <h2 class="m-0 fw-bold"><?php echo $total_students; ?></h2>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle p-3">
                    <i class="fas fa-users fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">AVERAGE MARKS</h6>
                    <h2 class="m-0 fw-bold"><?php echo round($avg_marks, 1); ?></h2>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                    <i class="fas fa-chart-line fs-4"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">Across all records</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">HIGHEST MARKS</h6>
                    <h2 class="m-0 fw-bold text-success"><?php echo $max_marks; ?></h2>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                    <i class="fas fa-award fs-4"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">Top performance</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-4 bg-white h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">LOWEST MARKS</h6>
                    <h2 class="m-0 fw-bold text-danger"><?php echo $min_marks; ?></h2>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3">
                    <i class="fas fa-arrow-down fs-4"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">Bottom score</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-12 mt-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="d-flex gap-2">
                <a href="<?php echo BASE_URL; ?>/students/create.php" class="btn btn-primary px-4 py-2">
                    <i class="fas fa-plus me-2"></i> Add New Student
                </a>
                <a href="<?php echo BASE_URL; ?>/students/index.php" class="btn btn-outline-secondary px-4 py-2">
                    <i class="fas fa-list me-2"></i> View All Students
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
