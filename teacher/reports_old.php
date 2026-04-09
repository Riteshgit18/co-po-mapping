<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

// Check if user is logged in and is a teacher
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../login.php');
    exit();
}

// Get filter parameters
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;
$semester_id = isset($_GET['semester_id']) ? (int)$_GET['semester_id'] : 0;
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'co_po';

// Get courses for filter dropdown
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");

// Get branches for filter dropdown
$branches_query = "SELECT * FROM branches";
if ($course_id > 0) {
    $branches_query .= " WHERE course_id = $course_id";
}
$branches = mysqli_query($conn, $branches_query);

// Get semesters for filter dropdown
$semesters_query = "SELECT * FROM semesters";
if ($course_id > 0) {
    $semesters_query .= " WHERE course_id = $course_id";
}
$semesters = mysqli_query($conn, $semesters_query);

// Get subjects for filter dropdown
$subjects_query = "SELECT s.*, b.branch_name, c.course_name, sem.semester_name 
                  FROM subjects s 
                  JOIN branches b ON s.branch_id = b.branch_id 
                  JOIN courses c ON s.course_id = c.course_id 
                  JOIN semesters sem ON s.semester_id = sem.semester_id 
                  WHERE 1=1";
if ($course_id > 0) {
    $subjects_query .= " AND s.course_id = $course_id";
}
if ($branch_id > 0) {
    $subjects_query .= " AND s.branch_id = $branch_id";
}
if ($semester_id > 0) {
    $subjects_query .= " AND s.semester_id = $semester_id";
}
$subjects = mysqli_query($conn, $subjects_query);

// Get CO-PO mapping data
$co_po_mapping = [];
$cos = [];
$pos = [];

if ($subject_id > 0) {
    // Get COs for the selected subject
    $cos_result = mysqli_query($conn, "SELECT * FROM cos WHERE subject_id = $subject_id ORDER BY co_code");
    while ($co = mysqli_fetch_assoc($cos_result)) {
        $cos[] = $co;
    }
    
    // Get POs
    $pos_result = mysqli_query($conn, "SELECT * FROM pos ORDER BY po_code");
    while ($po = mysqli_fetch_assoc($pos_result)) {
        $pos[] = $po;
    }
    
    // Get CO-PO mappings
    $mapping_result = mysqli_query($conn, "SELECT * FROM co_po_mappings WHERE subject_id = $subject_id");
    while ($mapping = mysqli_fetch_assoc($mapping_result)) {
        $co_po_mapping[$mapping['co_id']][$mapping['po_id']] = $mapping['mapping_level'];
    }
}

// Get CO-PSO mapping data
$co_pso_mapping = [];
$psos = [];

if ($subject_id > 0) {
    // Get PSOs for the selected course/branch
    $psos_result = mysqli_query($conn, "SELECT * FROM psos WHERE course_id = (SELECT course_id FROM subjects WHERE subject_id = $subject_id) AND branch_id = (SELECT branch_id FROM subjects WHERE subject_id = $subject_id) ORDER BY pso_code");
    while ($pso = mysqli_fetch_assoc($psos_result)) {
        $psos[] = $pso;
    }
    
    // Get CO-PSO mappings
    $mapping_result = mysqli_query($conn, "SELECT * FROM co_pso_mappings WHERE subject_id = $subject_id");
    while ($mapping = mysqli_fetch_assoc($mapping_result)) {
        $co_pso_mapping[$mapping['co_id']][$mapping['pso_id']] = $mapping['mapping_level'];
    }
}

// Get gap analysis data
$gap_analysis = [];

if ($subject_id > 0) {
    $gap_result = mysqli_query($conn, "SELECT * FROM gap_analysis WHERE subject_id = $subject_id");
    while ($gap = mysqli_fetch_assoc($gap_result)) {
        $gap_analysis[] = $gap;
    }
}

// Get reports data
$reports = [];

if ($subject_id > 0) {
    $reports_result = mysqli_query($conn, "SELECT * FROM reports WHERE subject_id = $subject_id ORDER BY created_at DESC");
    while ($report = mysqli_fetch_assoc($reports_result)) {
        $reports[] = $report;
    }
}

// Function to get color class for mapping level
function getMappingColorClass($level) {
    switch ($level) {
        case 3: return 'bg-success';
        case 2: return 'bg-warning';
        case 1: return 'bg-info';
        case 0: return 'bg-secondary';
        default: return 'bg-light';
    }
}

// Function to get gap severity class
function getGapSeverityClass($severity) {
    switch ($severity) {
        case 'High': return 'text-danger';
        case 'Medium': return 'text-warning';
        case 'Low': return 'text-info';
        default: return 'text-muted';
    }
}

$page_title = "Reports and Mapping Tables";
include 'includes/teacher_header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Reports and Mapping Tables</h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="course_id" class="form-label">Course</label>
                                <select name="course_id" id="course_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Courses</option>
                                    <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="branch_id" class="form-label">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Branches</option>
                                    <?php mysqli_data_seek($branches, 0); ?>
                                    <?php while ($branch = mysqli_fetch_assoc($branches)): ?>
                                        <option value="<?php echo $branch['branch_id']; ?>" <?php echo $branch_id == $branch['branch_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($branch['branch_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="semester_id" class="form-label">Semester</label>
                                <select name="semester_id" id="semester_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Semesters</option>
                                    <?php mysqli_data_seek($semesters, 0); ?>
                                    <?php while ($semester = mysqli_fetch_assoc($semesters)): ?>
                                        <option value="<?php echo $semester['semester_id']; ?>" <?php echo $semester_id == $semester['semester_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($semester['semester_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="subject_id" class="form-label">Subject</label>
                                <select name="subject_id" id="subject_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">Select Subject</option>
                                    <?php mysqli_data_seek($subjects, 0); ?>
                                    <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                                        <option value="<?php echo $subject['subject_id']; ?>" <?php echo $subject_id == $subject['subject_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </form>

                    <!-- Report Type Tabs -->
                    <?php if ($subject_id > 0): ?>
                        <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $report_type == 'co_po' ? 'active' : ''; ?>" 
                                        id="co-po-tab" data-bs-toggle="tab" data-bs-target="#co-po" type="button" role="tab">
                                    CO-PO Mapping
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $report_type == 'co_pso' ? 'active' : ''; ?>" 
                                        id="co-pso-tab" data-bs-toggle="tab" data-bs-target="#co-pso" type="button" role="tab">
                                    CO-PSO Mapping
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $report_type == 'gap_analysis' ? 'active' : ''; ?>" 
                                        id="gap-analysis-tab" data-bs-toggle="tab" data-bs-target="#gap-analysis" type="button" role="tab">
                                    Gap Analysis
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $report_type == 'reports' ? 'active' : ''; ?>" 
                                        id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
                                    Generated Reports
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="reportTabsContent">
                            <!-- CO-PO Mapping Tab -->
                            <div class="tab-pane fade <?php echo $report_type == 'co_po' ? 'show active' : ''; ?>" id="co-po" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>CO \ PO</th>
                                                <?php foreach ($pos as $po): ?>
                                                    <th class="text-center"><?php echo htmlspecialchars($po['po_code']); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cos as $co): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($co['co_code']); ?></strong><br>
                                                        <small><?php echo htmlspecialchars($co['co_statement']); ?></small>
                                                    </td>
                                                    <?php foreach ($pos as $po): ?>
                                                        <td class="text-center">
                                                            <?php 
                                                            $level = isset($co_po_mapping[$co['co_id']][$po['po_id']]) ? 
                                                                    $co_po_mapping[$co['co_id']][$po['po_id']] : 0;
                                                            ?>
                                                            <span class="badge <?php echo getMappingColorClass($level); ?>">
                                                                <?php echo $level; ?>
                                                            </span>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Mapping Level Legend:</h6>
                                    <div class="d-flex gap-3">
                                        <span><span class="badge bg-secondary">0</span> No Mapping</span>
                                        <span><span class="badge bg-info">1</span> Low</span>
                                        <span><span class="badge bg-warning">2</span> Medium</span>
                                        <span><span class="badge bg-success">3</span> High</span>
                                    </div>
                                </div>
                            </div>

                            <!-- CO-PSO Mapping Tab -->
                            <div class="tab-pane fade <?php echo $report_type == 'co_pso' ? 'show active' : ''; ?>" id="co-pso" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>CO \ PSO</th>
                                                <?php foreach ($psos as $pso): ?>
                                                    <th class="text-center"><?php echo htmlspecialchars($pso['pso_code']); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cos as $co): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($co['co_code']); ?></strong><br>
                                                        <small><?php echo htmlspecialchars($co['co_statement']); ?></small>
                                                    </td>
                                                    <?php foreach ($psos as $pso): ?>
                                                        <td class="text-center">
                                                            <?php 
                                                            $level = isset($co_pso_mapping[$co['co_id']][$pso['pso_id']]) ? 
                                                                    $co_pso_mapping[$co['co_id']][$pso['pso_id']] : 0;
                                                            ?>
                                                            <span class="badge <?php echo getMappingColorClass($level); ?>">
                                                                <?php echo $level; ?>
                                                            </span>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Mapping Level Legend:</h6>
                                    <div class="d-flex gap-3">
                                        <span><span class="badge bg-secondary">0</span> No Mapping</span>
                                        <span><span class="badge bg-info">1</span> Low</span>
                                        <span><span class="badge bg-warning">2</span> Medium</span>
                                        <span><span class="badge bg-success">3</span> High</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Gap Analysis Tab -->
                            <div class="tab-pane fade <?php echo $report_type == 'gap_analysis' ? 'show active' : ''; ?>" id="gap-analysis" role="tabpanel">
                                <?php if (empty($gap_analysis)): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No gap analysis data found for this subject.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>PO/PSO</th>
                                                    <th>Gap Type</th>
                                                    <th>Gap Value</th>
                                                    <th>Severity</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($gap_analysis as $gap): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($gap['target_type'] . ' ' . $gap['target_code']); ?></td>
                                                        <td><?php echo htmlspecialchars($gap['gap_type']); ?></td>
                                                        <td><?php echo number_format($gap['gap_value'], 2); ?></td>
                                                        <td class="<?php echo getGapSeverityClass($gap['severity']); ?>">
                                                            <strong><?php echo htmlspecialchars($gap['severity']); ?></strong>
                                                        </td>
                                                        <td>
                                                            <span class="badge <?php echo $gap['status'] == 'Resolved' ? 'bg-success' : 'bg-warning'; ?>">
                                                                <?php echo htmlspecialchars($gap['status']); ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Generated Reports Tab -->
                            <div class="tab-pane fade <?php echo $report_type == 'reports' ? 'show active' : ''; ?>" id="reports" role="tabpanel">
                                <?php if (empty($reports)): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No reports generated yet for this subject.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Report Name</th>
                                                    <th>Type</th>
                                                    <th>Generated Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($reports as $report): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($report['report_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($report['report_type']); ?></td>
                                                        <td><?php echo date('d M Y, h:i A', strtotime($report['created_at'])); ?></td>
                                                        <td>
                                                            <a href="#" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                            <a href="#" class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Please select a subject to view reports and mapping tables.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/teacher_footer.php'; ?>