<?php
/**
 * Gap Analysis Module
 * 
 * Page for analyzing gaps in CO-PO-PSO mappings - Teacher only.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';
require_once '../services/ai/mapping_service.php';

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
$gapAnalysis = [];
$subjectName = '';
$subjectCode = '';
$cos = [];
$pos = [];
$psos = [];

// If a subject is selected, perform gap analysis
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
    
    // Get existing mappings
    $sql = "SELECT m.*, c.co_code, p.po_code 
            FROM mapping_co_po m 
            JOIN co c ON m.co_id = c.id 
            JOIN po p ON m.po_id = p.id 
            WHERE c.subject_id = $selectedSubjectId 
            ORDER BY c.co_code, p.po_code";
    $result = executeQuery($conn, $sql);
    $coPoMappings = [];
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
    $coPsoMappings = [];
    if ($result) {
        $coPsoMappings = fetchAllRows($result);
    }
    
    // Perform gap analysis
    if (!empty($cos) && !empty($pos)) {
        $mappings = [
            'co_po_mappings' => $coPoMappings,
            'co_pso_mappings' => $coPsoMappings
        ];
        
        $gapAnalysis = generateGapAnalysis($mappings, $pos, $psos);
    }
}

// Include teacher header
$pageTitle = "Gap Analysis";
include_once 'includes/teacher_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-bar me-2"></i> Gap Analysis</h1>
            <p class="mb-0">Identify gaps in your CO-PO-PSO mappings and get improvement suggestions.</p>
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
                                <i class="fas fa-search me-2"></i> Analyze Gaps
                            </button>
                        </div>
                    </form>
                    
                    <!-- Gap Analysis Info -->
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="font-weight-bold text-primary mb-2">About Gap Analysis</h6>
                        <p class="small mb-2"><strong>What is Gap Analysis?</strong></p>
                        <p class="small mb-2">Gap analysis identifies areas where your Course Outcomes (COs) are not adequately mapped to Program Outcomes (POs) and Program Specific Outcomes (PSOs).</p>
                        
                        <p class="small mb-2"><strong>Gap Types:</strong></p>
                        <ul class="small mb-0">
                            <li><strong>Zero Mapping:</strong> No COs mapped to a PO/PSO</li>
                            <li><strong>Weak Mapping:</strong> Low correlation values (1) or average below 1.5</li>
                            <li><strong>Imbalance:</strong> Some POs/PSOs have many mappings while others have few</li>
                        </ul>
                        
                        <p class="small mt-3 mb-0"><strong>Why it matters:</strong></p>
                        <p class="small mb-0">Identifying gaps helps improve curriculum quality and meet accreditation requirements.</p>
                    </div>
                </div>
            </div>
            
            <!-- Gap Analysis Results -->
            <div class="col-lg-8">
                <?php if ($selectedSubjectId > 0): ?>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-bar me-2"></i> 
                                Gap Analysis for <?php echo htmlspecialchars($subjectCode . ' - ' . $subjectName); ?>
                            </h6>
                            <div>
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-print me-1"></i> Print Report
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-download me-1"></i> Export PDF
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($gapAnalysis)): ?>
                                <!-- Summary -->
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <div class="card border-left-danger shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                    High Severity
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $highGaps = array_filter($gapAnalysis, function($gap) {
                                                        return $gap['severity'] === 'high';
                                                    });
                                                    echo count($highGaps);
                                                    ?>
                                                </div>
                                                <div class="small text-muted">Critical gaps</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-left-warning shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Medium Severity
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $mediumGaps = array_filter($gapAnalysis, function($gap) {
                                                        return $gap['severity'] === 'medium';
                                                    });
                                                    echo count($mediumGaps);
                                                    ?>
                                                </div>
                                                <div class="small text-muted">Needs attention</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-left-success shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Total Gaps
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo count($gapAnalysis); ?>
                                                </div>
                                                <div class="small text-muted">All identified gaps</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Gap Details -->
                                <h5 class="mb-3">Gap Details</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>PO/PSO Code</th>
                                                <th>Description</th>
                                                <th>Severity</th>
                                                <th>Suggestions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($gapAnalysis as $gap): ?>
                                                <tr>
                                                    <td>
                                                        <?php 
                                                        $typeClass = '';
                                                        switch ($gap['type']) {
                                                            case 'zero_mapping': $typeClass = 'bg-danger'; break;
                                                            case 'weak_mapping': $typeClass = 'bg-warning'; break;
                                                            case 'imbalance': $typeClass = 'bg-info'; break;
                                                            default: $typeClass = 'bg-secondary';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $typeClass; ?>">
                                                            <?php echo str_replace('_', ' ', $gap['type']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($gap['po_code'] ?? $gap['pso_code']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $desc = htmlspecialchars($gap['description']);
                                                        if (strlen($desc) > 50) {
                                                            echo substr($desc, 0, 50) . '...';
                                                        } else {
                                                            echo $desc;
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $severityClass = '';
                                                        switch ($gap['severity']) {
                                                            case 'high': $severityClass = 'text-danger'; break;
                                                            case 'medium': $severityClass = 'text-warning'; break;
                                                            case 'low': $severityClass = 'text-success'; break;
                                                            default: $severityClass = 'text-secondary';
                                                        }
                                                        ?>
                                                        <span class="font-weight-bold <?php echo $severityClass; ?>">
                                                            <?php echo ucfirst($gap['severity']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <ul class="small mb-0">
                                                            <?php foreach ($gap['suggestions'] as $suggestion): ?>
                                                                <li><?php echo htmlspecialchars($suggestion); ?></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Improvement Actions -->
                                <div class="mt-4">
                                    <h5 class="mb-3">Recommended Actions</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-left-primary shadow h-100 py-2">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold text-primary mb-2">
                                                        <i class="fas fa-edit me-2"></i> Modify COs
                                                    </h6>
                                                    <p class="small mb-0">Update CO descriptions to better align with POs/PSOs.</p>
                                                    <ul class="small mb-0">
                                                        <li>Include relevant keywords from PO/PSO descriptions</li>
                                                        <li>Use action verbs (apply, analyze, design, etc.)</li>
                                                        <li>Make COs specific and measurable</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-left-success shadow h-100 py-2">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold text-success mb-2">
                                                        <i class="fas fa-plus-circle me-2"></i> Add Content
                                                    </h6>
                                                    <p class="small mb-0">Add course content to address gaps.</p>
                                                    <ul class="small mb-0">
                                                        <li>Include new topics or modules</li>
                                                        <li>Add practical exercises</li>
                                                        <li>Include case studies</li>
                                                        <li>Add projects or assignments</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold text-info mb-2">
                                                        <i class="fas fa-tasks me-2"></i> Assessment Changes
                                                    </h6>
                                                    <p class="small mb-0">Modify assessments to target gaps.</p>
                                                    <ul class="small mb-0">
                                                        <li>Add questions related to weak POs/PSOs</li>
                                                        <li>Include practical components</li>
                                                        <li>Use rubrics aligned with outcomes</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-left-warning shadow h-100 py-2">
                                                <div class="card-body">
                                                    <h6 class="font-weight-bold text-warning mb-2">
                                                        <i class="fas fa-chalkboard-teacher me-2"></i> Teaching Methods
                                                    </h6>
                                                    <p class="small mb-0">Adjust teaching approach.</p>
                                                    <ul class="small mb-0">
                                                        <li>Use active learning strategies</li>
                                                        <li>Include group discussions</li>
                                                        <li>Use demonstrations</li>
                                                        <li>Provide additional resources</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                    <h5 class="text-muted">No Gaps Found</h5>
                                    <p class="text-muted">Great! Your CO-PO-PSO mappings look good.</p>
                                    <p class="small text-muted">All your Course Outcomes are well-mapped to Program Outcomes and Program Specific Outcomes.</p>
                                    
                                    <div class="mt-4">
                                        <a href="view_mappings.php?subject_id=<?php echo $selectedSubjectId; ?>" class="btn btn-primary">
                                            <i class="fas fa-eye me-2"></i> View Mappings
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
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
                            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Select a Subject</h5>
                            <p class="text-muted">Choose a subject from the dropdown to analyze gaps in your CO-PO-PSO mappings.</p>
                            
                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-lightbulb me-2"></i> Gap Analysis Process</h6>
                                    <p class="mb-2">The gap analysis module helps you:</p>
                                    <ol>
                                        <li>Identify POs/PSOs with no or weak CO mappings</li>
                                        <li>Understand the impact on curriculum quality</li>
                                        <li>Get actionable suggestions for improvement</li>
                                        <li>Plan academic activities to address gaps</li>
                                    </ol>
                                    <p class="mb-0 mt-2"><strong>Benefits:</strong></p>
                                    <ul>
                                        <li>Improve accreditation readiness</li>
                                        <li>Enhance curriculum alignment</li>
                                        <li>Provide data-driven improvements</li>
                                    </ul>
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
// Simple functionality for gap analysis page
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Print report button
    const printButton = document.querySelector('a[href="#"]:has(.fa-print)');
    if (printButton) {
        printButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.print();
        });
    }
});
</script>

<?php
// Include teacher footer
include_once 'includes/teacher_footer.php';
?>