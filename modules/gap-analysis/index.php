<?php
/**
 * Gap Analysis Module
 * 
 * This module handles gap analysis functionality.
 * It can be included by any role that has permission to view gap analysis.
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod', 'teacher'])) {
    header('Location: ../../login.php');
    exit();
}

// Get filter parameters
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

// Get courses for filter dropdown
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");

// Get branches for filter dropdown
$branches_query = "SELECT * FROM branches";
if ($course_id > 0) {
    $branches_query .= " WHERE course_id = $course_id";
}
$branches = mysqli_query($conn, $branches_query);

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
$subjects = mysqli_query($conn, $subjects_query);

// Get gap analysis data
$gap_analysis = [];

if ($subject_id > 0) {
    $gap_result = mysqli_query($conn, "SELECT ga.*, 
                                             CASE 
                                                 WHEN ga.po_id IS NOT NULL THEN po.po_code
                                                 WHEN ga.pso_id IS NOT NULL THEN pso.pso_code
                                             END AS target_code,
                                             CASE 
                                                 WHEN ga.po_id IS NOT NULL THEN 'PO'
                                                 WHEN ga.pso_id IS NOT NULL THEN 'PSO'
                                             END AS target_type
                                      FROM gap_analysis ga
                                      LEFT JOIN po ON ga.po_id = po.id
                                      LEFT JOIN pso ON ga.pso_id = pso.id
                                      WHERE ga.subject_id = $subject_id
                                      ORDER BY ga.severity DESC, ga.target_type, ga.target_code");
    
    while ($gap = mysqli_fetch_assoc($gap_result)) {
        $gap_analysis[] = $gap;
    }
}

// Get suggestions for gaps
$suggestions = [];

if ($subject_id > 0) {
    $suggestion_result = mysqli_query($conn, "SELECT gs.*, ga.gap_description, ga.severity
                                             FROM gap_suggestions gs
                                             JOIN gap_analysis ga ON gs.gap_id = ga.gap_id
                                             WHERE ga.subject_id = $subject_id
                                             ORDER BY ga.severity DESC, gs.suggestion_type");
    
    while ($suggestion = mysqli_fetch_assoc($suggestion_result)) {
        $suggestions[] = $suggestion;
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

// Function to get suggestion type badge class
function getSuggestionTypeClass($type) {
    switch ($type) {
        case 'assignment': return 'bg-primary';
        case 'project': return 'bg-success';
        case 'seminar': return 'bg-info';
        case 'tutorial': return 'bg-warning';
        default: return 'bg-secondary';
    }
}

// Set page title
$page_title = "Gap Analysis";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i> Gap Analysis
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="course_id" class="form-label">Course</label>
                                <select name="course_id" id="course_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Courses</option>
                                    <?php mysqli_data_seek($courses, 0); ?>
                                    <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-4">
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

                    <?php if ($subject_id > 0): ?>
                        <?php if (empty($gap_analysis)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No gap analysis data found for this subject.
                            </div>
                        <?php else: ?>
                            <!-- Gap Analysis Table -->
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>PO/PSO</th>
                                            <th>Gap Type</th>
                                            <th>Gap Description</th>
                                            <th>Severity</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($gap_analysis as $gap): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($gap['target_type'] . ' ' . $gap['target_code']); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($gap['gap_type']); ?></td>
                                                <td><?php echo htmlspecialchars($gap['gap_description']); ?></td>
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

                            <!-- Suggestions for Gaps -->
                            <h5 class="mb-3">Improvement Suggestions</h5>
                            <?php if (empty($suggestions)): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    No improvement suggestions found for the identified gaps.
                                </div>
                            <?php else: ?>
                                <div class="accordion" id="suggestionsAccordion">
                                    <?php 
                                    $current_gap_id = null;
                                    $accordion_index = 0;
                                    
                                    foreach ($suggestions as $suggestion): 
                                        if ($current_gap_id !== $suggestion['gap_id']) {
                                            $current_gap_id = $suggestion['gap_id'];
                                            $accordion_index++;
                                    ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading<?php echo $accordion_index; ?>">
                                            <button class="accordion-button <?php echo $accordion_index > 1 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $accordion_index; ?>" aria-expanded="<?php echo $accordion_index == 1 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $accordion_index; ?>">
                                                <span class="<?php echo getGapSeverityClass($suggestion['severity']; ?>">
                                                    <?php echo htmlspecialchars($suggestion['target_type'] . ' ' . $suggestion['target_code']); ?>
                                                </span>
                                                - <?php echo htmlspecialchars($suggestion['gap_description']); ?>
                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo $accordion_index; ?>" class="accordion-collapse collapse <?php echo $accordion_index == 1 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $accordion_index; ?>" data-bs-parent="#suggestionsAccordion">
                                            <div class="accordion-body">
                                                <div class="list-group">
                                    <?php } ?>
                                                    <div class="list-group-item">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <h6 class="mb-1"><?php echo htmlspecialchars($suggestion['suggestion_text']); ?></h6>
                                                                <small>
                                                                    <span class="badge <?php echo getSuggestionTypeClass($suggestion['suggestion_type']); ?>">
                                                                        <?php echo ucfirst(htmlspecialchars($suggestion['suggestion_type'])); ?>
                                                                    </span>
                                                                </small>
                                                            </div>
                                                            <div>
                                                                <?php if ($suggestion['status'] == 'Pending'): ?>
                                                                    <button class="btn btn-sm btn-success" onclick="markSuggestionImplemented(<?php echo $suggestion['suggestion_id']; ?>)">
                                                                        <i class="fas fa-check"></i> Implement
                                                                    </button>
                                                                <?php else: ?>
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-check-circle"></i> Implemented
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                    <?php 
                                        // Check if next suggestion has different gap_id
                                        $next_suggestion = next($suggestions);
                                        prev($suggestions);
                                        
                                        if (!$next_suggestion || $next_suggestion['gap_id'] !== $suggestion['gap_id']) {
                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php 
                                        }
                                    endforeach; 
                                    ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Please select a subject to view gap analysis.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="../../teacher/dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function markSuggestionImplemented(suggestionId) {
    if (confirm('Are you sure you want to mark this suggestion as implemented?')) {
        // In a real implementation, this would make an AJAX call to update the suggestion status
        alert('Suggestion marked as implemented. This would update the database in a real implementation.');
        location.reload();
    }
}
</script>

<?php include '../../includes/footer.php'; ?>