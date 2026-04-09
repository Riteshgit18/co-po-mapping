<?php
/**
 * Delete PO - PO Management Module
 * 
 * This file handles the deletion of Program Outcomes (POs).
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Get PO ID from URL
$po_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify PO exists
$po = null;
if ($po_id > 0) {
    $po_result = mysqli_query($conn, "SELECT po.*, c.course_id 
                                      FROM po 
                                      JOIN courses c ON po.course_id = c.course_id 
                                      WHERE po.id = $po_id");
    if ($po_result && mysqli_num_rows($po_result) > 0) {
        $po = mysqli_fetch_assoc($po_result);
    }
}

// If PO doesn't exist, redirect back
if (!$po) {
    $_SESSION['error_message'] = 'Program Outcome not found.';
    header('Location: index.php');
    exit();
}

// Check if confirmation is received
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    // Delete PO
    $sql = "DELETE FROM po WHERE id = $po_id";
    
    if (executeQuery($conn, $sql)) {
        // Also delete any related mappings
        mysqli_query($conn, "DELETE FROM mapping_co_po WHERE po_id = $po_id");
        
        // Success - redirect back to PO list
        $_SESSION['success_message'] = 'Program Outcome (PO) deleted successfully.';
        header('Location: index.php?course_id=' . $po['course_id']);
        exit();
    } else {
        $_SESSION['error_message'] = 'Failed to delete Program Outcome. Please try again.';
        header('Location: index.php?course_id=' . $po['course_id']);
        exit();
    }
}

// Set page title
$page_title = "Delete Program Outcome (PO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-trash me-2"></i> Delete Program Outcome (PO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> You are about to delete a Program Outcome (PO). This action cannot be undone.
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($po['po_code']); ?></h5>
                            <p class="mb-0"><?php echo htmlspecialchars($po['po_description']); ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php?course_id=<?php echo $po['course_id']; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> No, Go Back
                        </a>
                        <a href="delete.php?id=<?php echo $po_id; ?>&confirm=yes" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Yes, Delete This PO
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>