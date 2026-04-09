<?php
/**
 * Add CO - CO Management Module
 * 
 * This file handles the addition of new Course Outcomes (COs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod', 'teacher'])) {
    header('Location: ../../login.php');
    exit();
}

// Get subject ID from URL
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

// Verify subject exists
$subject = null;
if ($subject_id > 0) {
    $subject_result = mysqli_query($conn, "SELECT s.*, b.branch_name, c.course_name, sem.semester_name 
                                          FROM subjects s 
                                          JOIN branches b ON s.branch_id = b.branch_id 
                                          JOIN courses c ON s.course_id = c.course_id 
                                          JOIN semesters sem ON s.semester_id = sem.semester_id 
                                          WHERE s.subject_id = $subject_id");
    if ($subject_result && mysqli_num_rows($subject_result) > 0) {
        $subject = mysqli_fetch_assoc($subject_result);
    }
}

// If subject doesn't exist, redirect back
if (!$subject) {
    header('Location: index.php');
    exit();
}

// Initialize variables
$co_code = '';
$co_statement = '';
$blooms_level = 'Remember';
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $co_code = sanitize_input($_POST['co_code'], $conn);
    $co_statement = sanitize_input($_POST['co_statement'], $conn);
    $blooms_level = sanitize_input($_POST['blooms_level'], $conn);
    
    // Validate inputs
    if (empty($co_code) || empty($co_statement)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if CO code already exists for this subject
        $check_result = mysqli_query($conn, "SELECT * FROM cos WHERE subject_id = $subject_id AND co_code = '$co_code'");
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'CO code "' . htmlspecialchars($co_code) . '" already exists for this subject.';
        } else {
            // Insert new CO
            $sql = "INSERT INTO cos (subject_id, co_code, co_statement, blooms_level, created_by, created_at) 
                    VALUES ($subject_id, '$co_code', '$co_statement', '$blooms_level', " . $_SESSION['user_id'] . ", NOW())";
            
            if (executeQuery($conn, $sql)) {
                // Success - redirect back to CO list
                $_SESSION['success_message'] = 'Course Outcome (CO) added successfully.';
                header('Location: index.php?subject_id=' . $subject_id);
                exit();
            } else {
                $error = 'Failed to add Course Outcome. Please try again.';
            }
        }
    }
}

// Set page title
$page_title = "Add Course Outcome (CO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-plus me-2"></i> Add Course Outcome (CO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5><?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?></h5>
                        <p class="text-muted mb-0">
                            <?php echo htmlspecialchars($subject['course_name'] . ' - ' . $subject['branch_name'] . ' - ' . $subject['semester_name']); ?>
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="addCOForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="co_code" class="form-label">CO Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="co_code" name="co_code" 
                                       value="<?php echo htmlspecialchars($co_code); ?>" 
                                       placeholder="e.g., CO1, CO2" required>
                                <div class="form-text">Enter a unique code for this Course Outcome (e.g., CO1, CO2)</div>
                            </div>
                            <div class="col-md-6">
                                <label for="blooms_level" class="form-label">Bloom's Taxonomy Level <span class="text-danger">*</span></label>
                                <select class="form-select" id="blooms_level" name="blooms_level" required>
                                    <option value="Remember" <?php echo $blooms_level === 'Remember' ? 'selected' : ''; ?>>Remember</option>
                                    <option value="Understand" <?php echo $blooms_level === 'Understand' ? 'selected' : ''; ?>>Understand</option>
                                    <option value="Apply" <?php echo $blooms_level === 'Apply' ? 'selected' : ''; ?>>Apply</option>
                                    <option value="Analyze" <?php echo $blooms_level === 'Analyze' ? 'selected' : ''; ?>>Analyze</option>
                                    <option value="Evaluate" <?php echo $blooms_level === 'Evaluate' ? 'selected' : ''; ?>>Evaluate</option>
                                    <option value="Create" <?php echo $blooms_level === 'Create' ? 'selected' : ''; ?>>Create</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="co_statement" class="form-label">CO Statement <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="co_statement" name="co_statement" rows="4" 
                                      placeholder="Enter the detailed statement of this Course Outcome" required><?php echo htmlspecialchars($co_statement); ?></textarea>
                            <div class="form-text">Clearly describe what students should be able to do after completing this course component.</div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?subject_id=<?php echo $subject_id; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to CO List
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Course Outcome
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>