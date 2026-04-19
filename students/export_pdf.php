<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Protect page
require_admin();

// Fetch filtered data (reuse logic from index.php)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at_desc';
$filter_type = isset($_GET['filter_type']) ? $_GET['filter_type'] : '';
$min_marks = isset($_GET['min_marks']) ? (int)$_GET['min_marks'] : 0;
$max_marks = isset($_GET['max_marks']) ? (int)$_GET['max_marks'] : 100;

$query = "SELECT name, email, marks FROM students WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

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

switch ($sort) {
    case 'marks_asc': $query .= " ORDER BY marks ASC"; break;
    case 'marks_desc': $query .= " ORDER BY marks DESC"; break;
    default: $query .= " ORDER BY created_at DESC"; break;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

// PDF Generation
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, 'Student Mark List', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, 'Generated on: ' . date('d M Y, H:i'), 0, 1, 'C');
        $this->Ln(10);
        
        // Colors, line width and bold font
        $this->SetFillColor(230, 230, 230);
        $this->SetTextColor(0);
        $this->SetDrawColor(50, 50, 50);
        $this->SetLineWidth(.3);
        $this->SetFont('', 'B');
        
        // Header
        $this->Cell(10, 7, '#', 1, 0, 'C', true);
        $this->Cell(80, 7, 'Name', 1, 0, 'L', true);
        $this->Cell(70, 7, 'Email', 1, 0, 'L', true);
        $this->Cell(30, 7, 'Marks', 1, 0, 'C', true);
        $this->Ln();
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$sn = 1;
foreach ($students as $student) {
    $pdf->Cell(10, 6, $sn++, 1);
    $pdf->Cell(80, 6, $student['name'], 1);
    $pdf->Cell(70, 6, $student['email'], 1);
    $pdf->Cell(30, 6, $student['marks'], 1, 0, 'C');
    $pdf->Ln();
}

$pdf->Output('D', 'Student_Mark_List_' . date('Y-m-d') . '.pdf');
exit;
?>
