<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/header.php';

// Protect page
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];
$success = false;

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    echo "<div class='alert alert-danger'>Student not found.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("Invalid CSRF token.");
    }

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'marks' => $_POST['marks'] ?? ''
    ];

    $errors = validate_student($data);

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, phone = ?, marks = ? WHERE id = ?");
            $stmt->execute([$data['name'], $data['email'], $data['phone'], (int)$data['marks'], $id]);
            $success = true;
            $student = array_merge($student, $data); // Update local copy for display
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors['email'] = "Email already exists.";
            } else {
                $errors['db'] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$csrf_token = generate_csrf_token();
?>

<div class="row g-4 justify-content-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center mb-4">
            <a href="index.php" class="btn btn-sm btn-light border me-3"><i class="fas fa-arrow-left"></i></a>
            <h2 class="fw-bold m-0">Edit Student</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> Student updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card p-4 border-0 shadow-sm">
            <form action="edit.php?id=<?php echo $id; ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Full Name</label>
                        <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo e($student['name']); ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Email Address</label>
                        <input type="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" value="<?php echo e($student['email']); ?>">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Phone Number</label>
                        <input type="text" name="phone" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" value="<?php echo e($student['phone']); ?>">
                        <?php if (isset($errors['phone'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Marks (0-100)</label>
                        <input type="number" name="marks" class="form-control <?php echo isset($errors['marks']) ? 'is-invalid' : ''; ?>" value="<?php echo e($student['marks']); ?>">
                        <?php if (isset($errors['marks'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['marks']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-warning px-5 fw-bold">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
