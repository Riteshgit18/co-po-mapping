<?php
/**
 * Add PSO - PSO Management Module
 * 
 * This file handles the addition of new Program Specific Outcomes (PSOs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod'])) {
    header('Location: ../../login.php');
    exit();
}

// Get course and branch IDs from URL
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;

// Verify course and branch exist
$course = null;
$branch = null;

if ($course_id > 0) {
    $course_result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = $course_id");
    if ($course_result && mysqli_num_rows($course_result) > 0) {
        $course = mysqli_fetch_assoc($course_result);
    }
}

if ($branch_id > 0) {
    $branch_result = mysqli_query($conn, "SELECT * FROM branches WHERE branch_id = $branch_id");
    if ($branch_result && mysqli_num_rows($branch_result) > 0) {
        $branch = mysqli_fetch_assoc($branch_result);
    }
}

// If course or branch doesn't exist, redirect back
if (!$course || !$branch) {
    header('Location: index.php');
    exit();
}

// Initialize variables
$pso_code = '';
$pso_statement = '';
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $pso_code = sanitize_input($_POST['pso_code'], $conn);
    $pso_statement = sanitize_input($_POST['pso_statement'], $conn);
    
    // Validate inputs
    if (empty($pso_code) || empty($pso_statement)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if PSO code already exists for this course/branch
        $check_result = mysqli_query($conn, "SELECT * FROM pso WHERE course_id = $course_id AND branch_id = $branch_id AND pso_code = '$pso_code'");
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'PSO code "' . htmlspecialchars($pso_code) . '" already exists for this course and branch.';
        } else {
            // Insert new PSO
            $sql = "INSERT INTO pso (pso_code, pso_statement, course_id, branch_id, created_by, created_at) 
                    VALUES ('$pso_code', '$pso_statement', $course_id, $branch_id, " . $_SESSION['user_id'] . ", NOW())";
            
            if (executeQuery($conn, $sql)) {
                // Success - redirect back to PSO list
                $_SESSION['success_message'] = 'Program Specific Outcome (PSO) added successfully.';
                header('Location: index.php?course_id=' . $course_id . '&branch_id=' . $branch_id);
                exit();
            } else {
                $error = 'Failed to add Program Specific Outcome. Please try again.';
            }
        }
    }
}

// Set page title
$page_title = "Add Program Specific Outcome (PSO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-plus me-2"></i> Add Program Specific Outcome (PSO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5><?php echo htmlspecialchars($course['course_name'] . ' - ' . $branch['branch_name']); ?></h5>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="addPSOForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pso_code" class="form-label">PSO Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pso_code" name="pso_code" 
                                       value="<?php echo htmlspecialchars($pso_code); ?>" 
                                       placeholder="e.g., PSO1, PSO2" required>
                                <div class="form-text">Enter a unique code for this Program Specific Outcome (e.g., PSO1, PSO2)</div>
                            </div>
                            <div class="col-md-6">
                                <label for="pso_statement" class="form-label">PSO Statement <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="pso_statement" name="pso_statement" rows="4" 
                                          placeholder="Enter the detailed statement of this Program Specific Outcome" required><?php echo htmlspecialchars($pso_statement); ?></textarea>
                                <div class="form-text">Clearly describe what graduates should be able to do in this specific area.</div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?course_id=<?php echo $course_id; ?>&branch_id=<?php echo $branch_id; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to PSO List
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Program Specific Outcome
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>