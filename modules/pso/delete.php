<?php
/**
 * Delete PSO - PSO Management Module
 * 
 * This file handles the deletion of Program Specific Outcomes (PSOs).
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

// Check if confirmation is received
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    // Delete PSO
    $sql = "DELETE FROM pso WHERE id = $pso_id";
    
    if (executeQuery($conn, $sql)) {
        // Also delete any related mappings
        mysqli_query($conn, "DELETE FROM mapping_co_pso WHERE pso_id = $pso_id");
        
        // Success - redirect back to PSO list
        $_SESSION['success_message'] = 'Program Specific Outcome (PSO) deleted successfully.';
        header('Location: index.php?course_id=' . $pso['course_id'] . '&branch_id=' . $pso['branch_id']);
        exit();
    } else {
        $_SESSION['error_message'] = 'Failed to delete Program Specific Outcome. Please try again.';
        header('Location: index.php?course_id=' . $pso['course_id'] . '&branch_id=' . $pso['branch_id']);
        exit();
    }
}

// Set page title
$page_title = "Delete Program Specific Outcome (PSO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-trash me-2"></i> Delete Program Specific Outcome (PSO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> You are about to delete a Program Specific Outcome (PSO). This action cannot be undone.
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($pso['pso_code']); ?></h5>
                            <p class="mb-0"><?php echo htmlspecialchars($pso['pso_statement']); ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php?course_id=<?php echo $pso['course_id']; ?>&branch_id=<?php echo $pso['branch_id']; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> No, Go Back
                        </a>
                        <a href="delete.php?id=<?php echo $pso_id; ?>&confirm=yes" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Yes, Delete This PSO
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>