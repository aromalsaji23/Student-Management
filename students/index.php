<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/header.php';

// Protect page
require_admin();

// Initialize variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = PER_PAGE;
$offset = ($page - 1) * $per_page;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at_desc';
$filter_type = isset($_GET['filter_type']) ? $_GET['filter_type'] : '';
$min_marks = isset($_GET['min_marks']) ? (int)$_GET['min_marks'] : 0;
$max_marks = isset($_GET['max_marks']) ? (int)$_GET['max_marks'] : 100;

// Build Query
$query = "SELECT * FROM students WHERE 1=1";
$params = [];

// Search filter
if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Marks filter
if ($filter_type == 'greater') {
    $query .= " AND marks > ?";
    $params[] = $min_marks;
} elseif ($filter_type == 'less') {
    $query .= " AND marks < ?";
    $params[] = $max_marks;
} elseif ($filter_type == 'between') {
    $query .= " AND marks BETWEEN ? AND ?";
    $params[] = $min_marks;
    $params[] = $max_marks;
}

// Sort logic
switch ($sort) {
    case 'marks_asc': $query .= " ORDER BY marks ASC"; break;
    case 'marks_desc': $query .= " ORDER BY marks DESC"; break;
    case 'created_at_asc': $query .= " ORDER BY created_at ASC"; break;
    default: $query .= " ORDER BY created_at DESC"; break;
}

// Total Count for Pagination
$count_query = str_replace("SELECT *", "SELECT COUNT(*)", $query);
$stmt_count = $pdo->prepare($count_query);
$stmt_count->execute($params);
$total_records = $stmt_count->fetchColumn();
$total_pages = ceil($total_records / $per_page);

// Final Query with Pagination
$query .= " LIMIT $per_page OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold m-0 text-dark">Student Mark List</h2>
        <div class="d-flex gap-2">
            <a href="export_pdf.php?<?php echo http_build_query($_GET); ?>" class="btn btn-outline-danger shadow-sm">
                <i class="fas fa-file-pdf me-2"></i> Export PDF
            </a>
            <a href="create.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i> Add Student
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="col-12">
        <div class="card p-3 border-0 bg-white">
            <form action="index.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Name or Email" value="<?php echo e($search); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Sort By</label>
                    <select name="sort" class="form-select">
                        <option value="created_at_desc" <?php echo $sort == 'created_at_desc' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="marks_asc" <?php echo $sort == 'marks_asc' ? 'selected' : ''; ?>>Marks (Low to High)</option>
                        <option value="marks_desc" <?php echo $sort == 'marks_desc' ? 'selected' : ''; ?>>Marks (High to Low)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Marks Filter</label>
                    <select name="filter_type" class="form-select" id="filterType">
                        <option value="">None</option>
                        <option value="greater" <?php echo $filter_type == 'greater' ? 'selected' : ''; ?>>Marks > X</option>
                        <option value="less" <?php echo $filter_type == 'less' ? 'selected' : ''; ?>>Marks < X</option>
                        <option value="between" <?php echo $filter_type == 'between' ? 'selected' : ''; ?>>Between</option>
                    </select>
                </div>
                <div class="col-md-3" id="marksRange" style="display: <?php echo in_array($filter_type, ['greater', 'less', 'between']) ? 'block' : 'none'; ?>;">
                    <div class="row g-2">
                        <div class="col">
                            <input type="number" name="min_marks" class="form-control" placeholder="Min" value="<?php echo $min_marks; ?>">
                        </div>
                        <div class="col">
                            <input type="number" name="max_marks" class="form-control" placeholder="Max" value="<?php echo $max_marks; ?>">
                        </div>
                    </div>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Apply</button>
                    <a href="index.php" class="btn btn-light border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="col-12">
        <div class="card border-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover m-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th class="text-center">Marks</th>
                            <th>Created Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">No students found.</td></tr>
                        <?php else: ?>
                            <?php $sn = $offset + 1; foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo $sn++; ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo e($student['name']); ?></div>
                                    </td>
                                    <td><?php echo e($student['email']); ?></td>
                                    <td><?php echo e($student['phone']); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?php echo $student['marks'] >= 40 ? 'bg-success' : 'bg-danger'; ?> px-3">
                                            <?php echo $student['marks']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M, Y', strtotime($student['created_at'])); ?></td>
                                    <td class="text-end">
                                        <a href="send_email.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-primary" title="Send Report">
                                            <i class="fas fa-paper-plane"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-warning ms-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger ms-1" onclick="confirmDelete(<?php echo $student['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="card-footer bg-white border-0 py-3">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center m-0">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <i class="fas fa-exclamation-circle text-danger fs-1 mb-3"></i>
                <h4 class="fw-bold">Are you sure?</h4>
                <p class="text-muted">You won't be able to revert this!</p>
                <div class="mt-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger px-4">Delete Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        document.getElementById('confirmDeleteBtn').href = 'delete.php?id=' + id;
        modal.show();
    }

    document.getElementById('filterType').addEventListener('change', function() {
        const range = document.getElementById('marksRange');
        if (this.value === '') {
            range.style.display = 'none';
        } else {
            range.style.display = 'block';
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
