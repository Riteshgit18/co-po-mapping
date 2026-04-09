<?php
/**
 * CO Management
 * 
 * Page for managing Course Outcomes (COs) - Teacher only.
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

// Handle CO deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $coId = (int)$_GET['delete'];
    
    // Verify CO belongs to this teacher
    $checkSql = "SELECT id FROM co WHERE id = $coId AND created_by = $userId";
    $checkResult = executeQuery($conn, $checkSql);
    
    if (mysqli_num_rows($checkResult) > 0) {
        $sql = "DELETE FROM co WHERE id = $coId";
        $result = executeQuery($conn, $sql);
        
        if ($result) {
            $_SESSION['success_message'] = "CO deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Failed to delete CO. It may be referenced in mappings.";
        }
    } else {
        $_SESSION['error_message'] = "You are not authorized to delete this CO.";
    }
    
    header('Location: co_management.php');
    exit();
}

// Handle form submission for adding new CO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_co'])) {
    $coCode = sanitize_input($_POST['co_code'], $conn);
    $coDescription = sanitize_input($_POST['co_description'], $conn);
    $subjectId = (int)$_POST['subject_id'];
    $isPredefined = isset($_POST['is_predefined']) ? 1 : 0;
    
    // Validate
    if (empty($coCode) || empty($coDescription) || empty($subjectId)) {
        $_SESSION['error_message'] = "Please fill all required fields.";
    } else {
        // Check if CO code already exists for this subject
        $checkSql = "SELECT id FROM co WHERE co_code = '$coCode' AND subject_id = $subjectId";
        $checkResult = executeQuery($conn, $checkSql);
        
        if (mysqli_num_rows($checkResult) > 0) {
            $_SESSION['error_message'] = "CO code '$coCode' already exists for this subject.";
        } else {
            $sql = "INSERT INTO co (co_code, co_description, subject_id, created_by, is_predefined) 
                    VALUES ('$coCode', '$coDescription', $subjectId, $userId, $isPredefined)";
            $result = executeQuery($conn, $sql);
            
            if ($result) {
                $_SESSION['success_message'] = "CO added successfully.";
            } else {
                $_SESSION['error_message'] = "Failed to add CO.";
            }
        }
    }
    
    header('Location: co_management.php');
    exit();
}

// Fetch all COs created by this teacher
$sql = "SELECT c.*, s.subject_name, s.subject_code 
        FROM co c 
        JOIN subjects s ON c.subject_id = s.id 
        WHERE c.created_by = $userId 
        ORDER BY s.subject_name, c.co_code";
$result = executeQuery($conn, $sql);
$cos = [];
if ($result) {
    $cos = fetchAllRows($result);
}

// Fetch subjects for this teacher's course
$sql = "SELECT id, subject_code, subject_name FROM subjects WHERE course_id = $courseId ORDER BY subject_name";
$subjectsResult = executeQuery($conn, $sql);
$subjects = [];
if ($subjectsResult) {
    $subjects = fetchAllRows($subjectsResult);
}

// Include teacher header
$pageTitle = "Manage Course Outcomes";
include_once 'includes/teacher_header.php';

// Display success/error messages
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> ' . $_SESSION['success_message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> ' . $_SESSION['error_message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error_message']);
}
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-list-alt me-2"></i> Manage Course Outcomes (COs)</h1>
            <p class="mb-0">Create and manage Course Outcomes for your subjects.</p>
        </div>
        <div>
            <a href="select_subject.php" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Add New CO
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Add CO Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-plus-circle me-2"></i> Add New CO</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="" onsubmit="return validateCOForm()">
                        <div class="mb-3">
                            <label for="co_code" class="form-label">CO Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="co_code" name="co_code" 
                                   placeholder="e.g., CO1, CO2, CO3" required>
                            <small class="text-muted">Unique code for the CO (e.g., CO1 for first outcome)</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="co_description" class="form-label">CO Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="co_description" name="co_description" 
                                      rows="4" placeholder="Describe the Course Outcome..." required></textarea>
                            <small class="text-muted">What should students be able to do after completing this course?</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-control" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>">
                                        <?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_predefined" name="is_predefined" value="1">
                            <label class="form-check-label" for="is_predefined">Predefined University CO</label>
                            <small class="form-text text-muted d-block">Check if this is a standard university-defined CO</small>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="add_co" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Add CO
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- CO Guidelines -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i> CO Guidelines</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>What are COs?</strong></p>
                    <p class="small mb-2">Course Outcomes are statements that describe what students are expected to know and be able to do upon successful completion of a course.</p>
                    
                    <p class="small mb-2"><strong>Bloom's Taxonomy Verbs:</strong></p>
                    <ul class="small mb-0">
                        <li><strong>Remember:</strong> define, list, recall</li>
                        <li><strong>Understand:</strong> explain, describe, interpret</li>
                        <li><strong>Apply:</strong> use, demonstrate, solve</li>
                        <li><strong>Analyze:</strong> compare, contrast, examine</li>
                        <li><strong>Evaluate:</strong> assess, judge, critique</li>
                        <li><strong>Create:</strong> design, develop, construct</li>
                    </ul>
                    
                    <p class="small mt-3 mb-0"><strong>Example:</strong> "CO1: Apply programming concepts to solve real-world problems using Python."</p>
                </div>
            </div>
        </div>

        <!-- CO List -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i> Your Course Outcomes (<?php echo count($cos); ?>)</h6>
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search COs..." id="searchCOs">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="coTable">
                            <thead>
                                <tr>
                                    <th>CO Code</th>
                                    <th>Description</th>
                                    <th>Subject</th>
                                    <th>Type</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cos)): ?>
                                    <?php foreach ($cos as $co): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($co['co_code']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $description = htmlspecialchars($co['co_description']);
                                                if (strlen($description) > 70) {
                                                    echo substr($description, 0, 70) . '...';
                                                    echo '<br><small class="text-muted">' . substr($description, 70, 50) . '...</small>';
                                                } else {
                                                    echo $description;
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <small><?php echo htmlspecialchars($co['subject_code']); ?></small><br>
                                                <strong><?php echo htmlspecialchars($co['subject_name']); ?></strong>
                                            </td>
                                            <td>
                                                <?php if ($co['is_predefined']): ?>
                                                    <span class="badge bg-info">University CO</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Custom CO</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($co['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="edit_co.php?id=<?php echo $co['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="map_co.php?co_id=<?php echo $co['id']; ?>" class="btn btn-outline-success" title="Map to PO/PSO">
                                                        <i class="fas fa-project-diagram"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $co['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirmDelete('Delete CO <?php echo htmlspecialchars($co['co_code']); ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="py-5">
                                                <i class="fas fa-list-alt fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No Course Outcomes Found</h5>
                                                <p class="text-muted">You haven't created any Course Outcomes yet.</p>
                                                <p class="small text-muted">COs define what students should achieve after completing a course.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- CO Statistics -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total COs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($cos); ?></div>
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
                                        Subjects with COs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                        $subjectIds = array_unique(array_column($cos, 'subject_id'));
                                        echo count($subjectIds);
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-book fa-2x text-gray-300"></i>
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
                                        University COs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                        $universityCOs = array_reduce($cos, function($carry, $co) {
                                            return $carry + ($co['is_predefined'] ? 1 : 0);
                                        }, 0);
                                        echo $universityCOs;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-university fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bolt me-2"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="select_subject.php" class="btn btn-outline-primary btn-block py-3">
                                <i class="fas fa-book me-2"></i> Select Subject & Add COs
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="auto_mapping.php" class="btn btn-outline-success btn-block py-3">
                                <i class="fas fa-robot me-2"></i> Auto Map COs to POs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality for COs
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchCOs');
    const tableRows = document.querySelectorAll('#coTable tbody tr');
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display