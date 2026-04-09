<?php
/**
 * Delete CO - CO Management Module
 * 
 * This file handles the deletion of Course Outcomes (COs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod', 'teacher'])) {
    header('Location: ../../login.php');
    exit();
}

// Get CO ID from URL
$co_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify CO exists
$co = null;
if ($co_id > 0) {
    $co_result = mysqli_query($conn, "SELECT co.*, s.subject_id 
                                      FROM cos co 
                                      JOIN subjects s ON co.subject_id = s.subject_id 
                                      WHERE co.co_id = $co_id");
    if ($co_result && mysqli_num_rows($co_result) > 0) {
        $co = mysqli_fetch_assoc($co_result);
    }
}

// If CO doesn't exist, redirect back
if (!$co) {
    $_SESSION['error_message'] = 'Course Outcome not found.';
    header('Location: index.php');
    exit();
}

// Check if confirmation is received
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    // Delete CO
    $sql = "DELETE FROM cos WHERE co_id = $co_id";
    
    if (executeQuery($conn, $sql)) {
        // Also delete any related mappings
        mysqli_query($conn, "DELETE FROM mapping_co_po WHERE co_id = $co_id");
        mysqli_query($conn, "DELETE FROM mapping_co_pso WHERE co_id = $co_id");
        
        // Success - redirect back to CO list
        $_SESSION['success_message'] = 'Course Outcome (CO) deleted successfully.';
        header('Location: index.php?subject_id=' . $co['subject_id']);
        exit();
    } else {
        $_SESSION['error_message'] = 'Failed to delete Course Outcome. Please try again.';
        header('Location: index.php?subject_id=' . $co['subject_id']);
        exit();
    }
}

// Set page title
$page_title = "Delete Course Outcome (CO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-trash me-2"></i> Delete Course Outcome (CO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> You are about to delete a Course Outcome (CO). This action cannot be undone.
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($co['co_code']); ?></h5>
                            <p class="mb-0"><?php echo htmlspecialchars($co['co_statement']); ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php?subject_id=<?php echo $co['subject_id']; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> No, Go Back
                        </a>
                        <a href="delete.php?id=<?php echo $co_id; ?>&confirm=yes" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Yes, Delete This CO
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>