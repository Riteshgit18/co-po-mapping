<?php
/**
 * Add PO - PO Management Module
 * 
 * This file handles the addition of new Program Outcomes (POs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Get course ID from URL
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Verify course exists
$course = null;
if ($course_id > 0) {
    $course_result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = $course_id");
    if ($course_result && mysqli_num_rows($course_result) > 0) {
        $course = mysqli_fetch_assoc($course_result);
    }
}

// If course doesn't exist, redirect back
if (!$course) {
    header('Location: index.php');
    exit();
}

// Initialize variables
$po_code = '';
$po_description = '';
$category = 'Engineering Knowledge';
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $po_code = sanitize_input($_POST['po_code'], $conn);
    $po_description = sanitize_input($_POST['po_description'], $conn);
    $category = sanitize_input($_POST['category'], $conn);
    
    // Validate inputs
    if (empty($po_code) || empty($po_description)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if PO code already exists for this course
        $check_result = mysqli_query($conn, "SELECT * FROM po WHERE course_id = $course_id AND po_code = '$po_code'");
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'PO code "' . htmlspecialchars($po_code) . '" already exists for this course.';
        } else {
            // Insert new PO
            $sql = "INSERT INTO po (po_code, po_description, course_id, category, created_by, created_at) 
                    VALUES ('$po_code', '$po_description', $course_id, '$category', " . $_SESSION['user_id'] . ", NOW())";
            
            if (executeQuery($conn, $sql)) {
                // Success - redirect back to PO list
                $_SESSION['success_message'] = 'Program Outcome (PO) added successfully.';
                header('Location: index.php?course_id=' . $course_id);
                exit();
            } else {
                $error = 'Failed to add Program Outcome. Please try again.';
            }
        }
    }
}

// Set page title
$page_title = "Add Program Outcome (PO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-plus me-2"></i> Add Program Outcome (PO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5><?php echo htmlspecialchars($course['course_name']); ?></h5>
                        <p class="text-muted mb-0">
                            Duration: <?php echo htmlspecialchars($course['duration_years']); ?> years
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="addPOForm">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="po_code" class="form-label">PO Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="po_code" name="po_code" 
                                       value="<?php echo htmlspecialchars($po_code); ?>" 
                                       placeholder="e.g., PO1, PO2" required>
                                <div class="form-text">Enter a unique code for this Program Outcome (e.g., PO1, PO2)</div>
                            </div>
                            <div class="col-md-8">
                                <label for="po_description" class="form-label">PO Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="po_description" name="po_description" rows="3" 
                                          placeholder="Enter the detailed description of this Program Outcome" required><?php echo htmlspecialchars($po_description); ?></textarea>
                                <div class="form-text">Describe what graduates should be able to do after completing the program.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="Engineering Knowledge" <?php echo $category === 'Engineering Knowledge' ? 'selected' : ''; ?>>Engineering Knowledge</option>
                                    <option value="Problem Analysis" <?php echo $category === 'Problem Analysis' ? 'selected' : ''; ?>>Problem Analysis</option>
                                    <option value="Design/Development" <?php echo $category === 'Design/Development' ? 'selected' : ''; ?>>Design/Development</option>
                                    <option value="Investigation" <?php echo $category === 'Investigation' ? 'selected' : ''; ?>>Investigation</option>
                                    <option value="Modern Tool Usage" <?php echo $category === 'Modern Tool Usage' ? 'selected' : ''; ?>>Modern Tool Usage</option>
                                    <option value="Engineer and Society" <?php echo $category === 'Engineer and Society' ? 'selected' : ''; ?>>Engineer and Society</option>
                                    <option value="Environment and Sustainability" <?php echo $category === 'Environment and Sustainability' ? 'selected' : ''; ?>>Environment and Sustainability</option>
                                    <option value="Ethics" <?php echo $category === 'Ethics' ? 'selected' : ''; ?>>Ethics</option>
                                    <option value="Individual and Team Work" <?php echo $category === 'Individual and Team Work' ? 'selected' : ''; ?>>Individual and Team Work</option>
                                    <option value="Communication" <?php echo $category === 'Communication' ? 'selected' : ''; ?>>Communication</option>
                                    <option value="Project Management and Finance" <?php echo $category === 'Project Management and Finance' ? 'selected' : ''; ?>>Project Management and Finance</option>
                                    <option value="Life-long Learning" <?php echo $category === 'Life-long Learning' ? 'selected' : ''; ?>>Life-long Learning</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?course_id=<?php echo $course_id; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to PO List
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Program Outcome
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>