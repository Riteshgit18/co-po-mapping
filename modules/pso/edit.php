<?php
/**
 * Edit PSO - PSO Management Module
 * 
 * This file handles the editing of existing Program Specific Outcomes (PSOs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod'])) {
    header('Location: ../../login.php');
    exit();
}

// Get PSO ID from URL
$pso_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify PSO exists
$pso = null;
if ($pso_id > 0) {
    $pso_result = mysqli_query($conn, "SELECT pso.*, c.course_name, b.branch_name 
                                      FROM pso 
                                      JOIN courses c ON pso.course_id = c.course_id 
                                      JOIN branches b ON pso.branch_id = b.branch_id 
                                      WHERE pso.id = $pso_id");
    if ($pso_result && mysqli_num_rows($pso_result) > 0) {
        $pso = mysqli_fetch_assoc($pso_result);
    }
}

// If PSO doesn't exist, redirect back
if (!$pso) {
    $_SESSION['error_message'] = 'Program Specific Outcome not found.';
    header('Location: index.php');
    exit();
}

// Initialize variables with current PSO data
$pso_code = $pso['pso_code'];
$pso_statement = $pso['pso_statement'];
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
        // Check if PSO code already exists for this course/branch (excluding current PSO)
        $check_result = mysqli_query($conn, "SELECT * FROM pso WHERE course_id = " . $pso['course_id'] . " AND branch_id = " . $pso['branch_id'] . " AND pso_code = '$pso_code' AND id != $pso_id");
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'PSO code "' . htmlspecialchars($pso_code) . '" already exists for this course and branch.';
        } else {
            // Update PSO
            $sql = "UPDATE pso SET 
                    pso_code = '$pso_code', 
                    pso_statement = '$pso_statement', 
                    updated_by = " . $_SESSION['user_id'] . ", 
                    updated_at = NOW() 
                    WHERE id = $pso_id";
            
            if (executeQuery($conn, $sql)) {
                // Success - redirect back to PSO list
                $_SESSION['success_message'] = 'Program Specific Outcome (PSO) updated successfully.';
                header('Location: index.php?course_id=' . $pso['course_id'] . '&branch_id=' . $pso['branch_id']);
                exit();
            } else {
                $error = 'Failed to update Program Specific Outcome. Please try again.';
            }
        }
    }
}

// Set page title
$page_title = "Edit Program Specific Outcome (PSO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i> Edit Program Specific Outcome (PSO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5><?php echo htmlspecialchars($pso['course_name'] . ' - ' . $pso['branch_name']); ?></h5>
                        <p class="text-muted mb-0">
                            Editing PSO: <strong><?php echo htmlspecialchars($pso['pso_code']); ?></strong>
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="editPSOForm">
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
                            <a href="index.php?course_id=<?php echo $pso['course_id']; ?>&branch_id=<?php echo $pso['branch_id']; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to PSO List
                            </a>
                            <div>
                                <a href="delete.php?id=<?php echo $pso_id; ?>" class="btn btn-danger me-2" 
                                   onclick="return confirm('Are you sure you want to delete this PSO?');">
                                    <i class="fas fa-trash me-2"></i> Delete
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Program Specific Outcome
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>