<?php
/**
 * Syllabus Module
 * 
 * Page for viewing subject syllabus - Teacher only.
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

// Fetch subjects for this teacher's course
$sql = "SELECT id, subject_code, subject_name FROM subjects WHERE course_id = $courseId ORDER BY subject_name";
$subjectsResult = executeQuery($conn, $sql);
$subjects = [];
if ($subjectsResult) {
    $subjects = fetchAllRows($subjectsResult);
}

// Initialize variables
$selectedSubjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$subjectName = '';
$subjectCode = '';

// If a subject is selected, fetch its info
if ($selectedSubjectId > 0) {
    // Get subject info
    $sql = "SELECT subject_code, subject_name FROM subjects WHERE id = $selectedSubjectId AND course_id = $courseId";
    $result = executeQuery($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $subjectInfo = fetchSingleRow($result);
        $subjectCode = $subjectInfo['subject_code'];
        $subjectName = $subjectInfo['subject_name'];
    }
}

// Include teacher header
$pageTitle = "View Syllabus";
include_once 'includes/teacher_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-book-open me-2"></i> Syllabus Module</h1>
            <p class="mb-0">View syllabus for your subjects. Select a subject to see its detailed syllabus.</p>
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
                                <i class="fas fa-eye me-2"></i> View Syllabus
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
            
            <!-- Quick Help -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-question-circle me-2"></i> Syllabus Help</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>What is a syllabus?</strong></p>
                    <p class="small mb-2">A syllabus outlines the course content, learning objectives, assessment methods, and schedule for a subject.</p>
                    
                    <p class="small mb-2"><strong>Typical Syllabus Components:</strong></p>
                    <ul class="small mb-0">
                        <li>Course objectives and outcomes</li>
                        <li>Topics and schedule</li>
                        <li>Textbooks and references</li>
                        <li>Assessment methods</li>
                        <li>Grading policy</li>
                        <li>Academic policies</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Syllabus Display -->
        <div class="col-lg-8">
            <?php if ($selectedSubjectId > 0): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-file-alt me-2"></i> 
                            Syllabus for <?php echo htmlspecialchars($subjectCode . ' - ' . $subjectName); ?>
                        </h6>
                        <div>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-print me-1"></i> Print
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-download me-1"></i> Download
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="syllabus-content">
                            <h5 class="mb-3">Syllabus Details</h5>
                            
                            <!-- Sample Syllabus Structure -->
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i> Sample Syllabus Structure</h6>
                                <p class="mb-2">This is a sample syllabus structure. In a real implementation, the actual syllabus would be stored in the database.</p>
                                
                                <div class="p-3 bg-white border rounded">
                                    <h5>B.Tech Computer Science & Engineering</h5>
                                    <h6>Subject: <?php echo htmlspecialchars($subjectName); ?> (<?php echo htmlspecialchars($subjectCode); ?>)</h6>
                                    
                                    <h6 class="mt-3">Course Objectives:</h6>
                                    <ul>
                                        <li>Understand fundamental concepts of the subject</li>
                                        <li>Apply theoretical knowledge to practical problems</li>
                                        <li>Develop analytical and problem-solving skills</li>
                                    </ul>
                                    
                                    <h6>Course Outcomes (COs):</h6>
                                    <ul>
                                        <li>CO1: Explain core concepts of the subject</li>
                                        <li>CO2: Apply concepts to solve problems</li>
                                        <li>CO3: Analyze and evaluate solutions</li>
                                    </ul>
                                    
                                    <h6>Assessment Methods:</h6>
                                    <ul>
                                        <li>Mid-term Examination: 30%</li>
                                        <li>End-term Examination: 40%</li>
                                        <li>Assignments and Projects: 20%</li>
                                        <li>Class Participation: 10%</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Related Actions -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            View COs</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="co_management.php" class="text-decoration-none">
                                                <i class="fas fa-list-alt me-2"></i> Course Outcomes
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-list-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Map COs</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="auto_mapping.php" class="text-decoration-none">
                                                <i class="fas fa-project-diagram me-2"></i> Auto Mapping
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-project-diagram fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Gap Analysis</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="gap_analysis.php" class="text-decoration-none">
                                                <i class="fas fa-chart-bar me-2"></i> Analyze Gaps
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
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
                            <i class="fas fa-book fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Select a Subject</h5>
                            <p class="text-muted">Choose a subject from the dropdown on the left to view its syllabus.</p>
                            
                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-lightbulb me-2"></i> Tip</h6>
                                    <p class="mb-0">The syllabus module helps you understand the course structure, which is essential for creating accurate Course Outcomes (COs) and mapping them to Program Outcomes (POs).</p>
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
// Simple functionality for syllabus page
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Print syllabus button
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