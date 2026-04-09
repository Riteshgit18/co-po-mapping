<?php
/**
 * View Mappings Module
 * 
 * Page for viewing CO-PO and CO-PO-PSO mappings - Teacher only.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to teacher only
restrictToRoles(['teacher']);

// Get database connection
global $conn;
$userId = getUserId();

// Get teacher's course info
$sql = "SELECT course_id FROM users WHERE id = $userId";
$result = executeQuery($conn, $sql);
$teacherInfo = fetchSingleRow($result);
$courseId = $teacherInfo['course_id'] ?? 0;

// Get selected subject ID
$selectedSubjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

// Fetch subjects for this teacher's course
$sql = "SELECT id, subject_code, subject_name FROM subjects WHERE course_id = $courseId ORDER BY subject_name";
$subjectsResult = executeQuery($conn, $sql);
$subjects = [];
if ($subjectsResult) {
    $subjects = fetchAllRows($subjectsResult);
}

// Initialize variables
$subjectName = '';
$subjectCode = '';
$cos = [];
$pos = [];
$psos = [];
$coPoMappings = [];
$coPsoMappings = [];

// If a subject is selected, fetch its data
if ($selectedSubjectId > 0) {
    // Get subject info
    $sql = "SELECT subject_code, subject_name FROM subjects WHERE id = $selectedSubjectId AND course_id = $courseId";
    $result = executeQuery($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $subjectInfo = fetchSingleRow($result);
        $subjectCode = $subjectInfo['subject_code'];
        $subjectName = $subjectInfo['subject_name'];
    }
    
    // Get COs for this subject
    $sql = "SELECT * FROM co WHERE subject_id = $selectedSubjectId ORDER BY co_code";
    $result = executeQuery($conn, $sql);
    if ($result) {
        $cos = fetchAllRows($result);
    }
    
    // Get POs for this course
    $sql = "SELECT * FROM po WHERE course_id = $courseId ORDER BY po_code";
    $result = executeQuery($conn, $sql);
    if ($result) {
        $pos = fetchAllRows($result);
    }
    
    // Get PSOs for this course
    $sql = "SELECT * FROM pso WHERE course_id = $courseId ORDER BY pso_code";
    $result = executeQuery($conn, $sql);
    if ($result) {
        $psos = fetchAllRows($result);
    }
    
    // Get CO-PO mappings
    $sql = "SELECT m.*, c.co_code, p.po_code 
            FROM mapping_co_po m 
            JOIN co c ON m.co_id = c.id 
            JOIN po p ON m.po_id = p.id 
            WHERE c.subject_id = $selectedSubjectId 
            ORDER BY c.co_code, p.po_code";
    $result = executeQuery($conn, $sql);
    if ($result) {
        $coPoMappings = fetchAllRows($result);
    }
    
    // Get CO-PSO mappings
    $sql = "SELECT m.*, c.co_code, ps.pso_code 
            FROM mapping_co_pso m 
            JOIN co c ON m.co_id = c.id 
            JOIN pso ps ON m.pso_id = ps.id 
            WHERE c.subject_id = $selectedSubjectId 
            ORDER BY c.co_code, ps.pso_code";
    $result = executeQuery($conn, $sql);
    if ($result) {
        $coPsoMappings = fetchAllRows($result);
    }
}

// Include teacher header
$pageTitle = "View Mappings";
include_once 'includes/teacher_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-project-diagram me-2"></i> View Mappings</h1>
            <p class="mb-0">View and manage CO-PO and CO-PO-PSO mappings for your subjects.</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Subject Selection -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-book me-2"></i> Select Subject</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Choose Subject</label>
                            <select class="form-control" id="subject_id" name="subject_id" onchange="this.form.submit()">
                                <option value="">-- Select a Subject --</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>" <?php echo $selectedSubjectId == $subject['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i> View Mappings
                            </button>
                        </div>
                    </form>
                    
                    <!-- Subject Info (if selected) -->
                    <?php if ($selectedSubjectId > 0): ?>
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="font-weight-bold text-primary mb-2">Subject Information</h6>
                            <p class="mb-1"><strong>Code:</strong> <?php echo htmlspecialchars($subjectCode); ?></p>
                            <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($subjectName); ?></p>
                            <p class="mb-0"><strong>Course:</strong> B.Tech (Computer Science & Engineering)</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Mapping Display -->
            <div class="col-lg-8">
                <?php if ($selectedSubjectId > 0): ?>
                    <!-- CO-PO Mapping Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-project-diagram me-2"></i> CO-PO Mapping
                            </h6>
                            <div>
                                <a href="auto_mapping.php?subject_id=<?php echo $selectedSubjectId; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-robot me-1"></i> Auto Generate
                                </a>
                                <a href="manual_mapping.php?subject_id=<?php echo $selectedSubjectId; ?>" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-edit me-1"></i> Manual Edit
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-mapping">
                                    <thead>
                                        <tr>
                                            <th class="text-center" rowspan="2">CO \ PO</th>
                                            <?php foreach ($pos as $po): ?>
                                                <th class="text-center"><?php echo htmlspecialchars($po['po_code']); ?></th>
                                            <?php endforeach; ?>
                                            <th class="text-center">Average</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cos as $co): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <strong><?php echo htmlspecialchars($co['co_code']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $coDesc = htmlspecialchars($co['co_description']);
                                                    if (strlen($coDesc) > 40) {
                                                        echo substr($coDesc, 0, 40) . '...';
                                                    } else {
                                                        echo $coDesc;
                                                    }
                                                    ?>
                                                </td>
                                                <?php 
                                                $rowSum = 0;
                                                foreach ($pos as $po) {
                                                    $mappingValue = 0;
                                                    foreach ($coPoMappings as $mapping) {
                                                        if ($mapping['co_id'] == $co['id'] && $mapping['po_id'] == $po['id']) {
                                                            $mappingValue = $mapping['mapping_value'];
                                                            break;
                                                        }
                                                    }
                                                    $rowSum += $mappingValue;
                                                    
                                                    // Color code based on value
                                                    $bgClass = '';
                                                    switch ($mappingValue) {
                                                        case 0: $bgClass = 'bg-light text-muted'; break;
                                                        case 1: $bgClass = 'bg-warning text-dark'; break;
                                                        case 2: $bgClass = 'bg-info text-white'; break;
                                                        case 3: $bgClass = 'bg-success text-white'; break;
                                                        default: $bgClass = 'bg-light text-muted';
                                                    }
                                                    ?>
                                                    <td class="text-center <?php echo $bgClass; ?>">
                                                        <?php echo $mappingValue; ?>
                                                    </td>
                                                }
                                                ?>
                                                <td class="text-center">
                                                    <strong><?php echo count($pos) > 0 ? round($rowSum / count($pos), 1) : '-'; ?></strong>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Legend -->
                            <div class="mt-3">
                                <h6 class="font-weight-bold text-primary mb-2">Mapping Scale</h6>
                                <div class="d-flex gap-3">
                                    <div>
                                        <span class="badge bg-light text-muted">0</span> = No correlation
                                    </div>
                                    <div>
                                        <span class="badge bg-warning text-dark">1</span> = Low correlation
                                    </div>
                                    <div>
                                        <span class="badge bg-info text-white">2</span> = Moderate correlation
                                    </div>
                                    <div>
                                        <span class="badge bg-success text-white">3</span> = High correlation
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- CO-PSO Mapping Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-project-diagram me-2"></i> CO-PSO Mapping
                            </h6>
                            <div>
                                <a href="auto_mapping.php?subject_id=<?php echo $selectedSubjectId; ?>&include_pso=1" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-robot me-1"></i> Auto Generate
                                </a>
                                <a href="manual_mapping.php?subject_id=<?php echo $selectedSubjectId; ?>&include_pso=1" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-edit me-1"></i> Manual Edit
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-mapping">
                                    <thead>
                                        <tr>
                                            <th class="text-center" rowspan="2">CO \ PSO</th>
                                            <?php foreach ($psos as $pso): ?>
                                                <th class="text-center"><?php echo htmlspecialchars($pso['pso_code']); ?></th>
                                            <?php endforeach; ?>
                                            <th class="text-center">Average</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cos as $co): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <strong><?php echo htmlspecialchars($co['co_code']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $coDesc = htmlspecialchars($co['co_description']);
                                                    if (strlen($coDesc) > 40) {
                                                        echo substr($coDesc, 0, 40) . '...';
                                                    } else {
                                                        echo $coDesc;
                                                    }
                                                    ?>
                                                </td>
                                                <?php 
                                                $rowSum = 0;
                                                foreach ($psos as $pso) {
                                                    $mappingValue = 0;
                                                    foreach ($coPsoMappings as $mapping) {
                                                        if ($mapping['co_id'] == $co['id'] && $mapping['pso_id'] == $pso['id']) {
                                                            $mappingValue = $mapping['mapping_value'];
                                                            break;
                                                        }
                                                    }
                                                    $rowSum += $mappingValue;
                                                    
                                                    // Color code based on value
                                                    $bgClass = '';
                                                    switch ($mappingValue) {
                                                        case 0: $bgClass = 'bg-light text-muted'; break;
                                                        case 1: $bgClass = 'bg-warning text-dark'; break;
                                                        case 2: $bgClass = 'bg-info text-white'; break;
                                                        case 3: $bgClass = 'bg-success text-white'; break;
                                                        default: $bgClass = 'bg-light text-muted';
                                                    }
                                                    ?>
                                                    <td class="text-center <?php echo $bgClass; ?>">
                                                        <?php echo $mappingValue; ?>
                                                    </td>
                                                }
                                                ?>
                                                <td class="text-center">
                                                    <strong><?php echo count($psos) > 0 ? round($rowSum / count($psos), 1) : '-'; ?></strong>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mapping Summary -->
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-pie me-2"></i> Mapping Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-primary">CO-PO Mapping</h6>
                                        <ul class="small mb-0">
                                            <li><strong>Total COs:</strong> <?php echo count($cos); ?></li>
                                            <li><strong>Total POs:</strong> <?php echo count($pos); ?></li>
                                            <li><strong>Total Mappings:</strong> <?php echo count($coPoMappings); ?></li>
                                            <li><strong>Non-zero Mappings:</strong> 
                                                <?php 
                                                $nonZero = array_filter($coPoMappings, function($m) {
                                                    return $m['mapping_value'] > 0;
                                                });
                                                echo count($nonZero);
                                                ?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-primary">CO-PSO Mapping</h6>
                                        <ul class="small mb-0">
                                            <li><strong>Total COs:</strong> <?php echo count($cos); ?></li>
                                            <li><strong>Total PSOs:</strong> <?php echo count($psos); ?></li>
                                            <li><strong>Total Mappings:</strong> <?php echo count($coPsoMappings); ?></li>
                                            <li><strong>Non-zero Mappings:</strong> 
                                                <?php 
                                                $nonZero = array_filter($coPsoMappings, function($m) {
                                                    return $m['mapping_value'] > 0;
                                                });
                                                echo count($nonZero);
                                                ?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="text-center">
                                <a href="gap_analysis.php?subject_id=<?php echo $selectedSubjectId; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar me-2"></i> Analyze Gaps
                                </a>
                                <a href="reports.php?subject_id=<?php echo $selectedSubjectId; ?>" class="btn btn-outline-success">
                                    <i class="fas fa-file-alt me-2"></i> Generate Report
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- No subject selected -->
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i> Instructions</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="fas fa-project-diagram fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">Select a Subject</h5>
                                <p class="text-muted">Choose a subject from the dropdown to view its CO-PO and CO-PSO mappings.</p>
                                
                                <div class="mt-4">
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-lightbulb me-2"></i> Mapping Features</h6>
                                        <p class="mb-2">The mapping module provides:</p>
                                        <ul>
                                            <li>View CO-PO mapping table with color-coded values</li>
                                            <li>View CO-PSO mapping table with color-coded values</li>
                                            <li>See average mapping values for each CO</li>
                                            <li>Generate reports for documentation</li>
                                            <li>Analyze gaps in coverage</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Simple functionality for view mappings page
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Print mapping tables
    const printButtons = document.querySelectorAll('a[href="#"]:has(.fa-print)');
    printButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            window.print();
        });
    });
});
</script>

<?php
// Include teacher footer
include_once 'includes/teacher_footer.php';
?>