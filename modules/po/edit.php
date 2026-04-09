<?php
/**
 * Edit PO - PO Management Module
 * 
 * This file handles the editing of existing Program Outcomes (POs).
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
    $po_result = mysqli_query($conn, "SELECT po.*, c.course_name 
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

// Initialize variables with current PO data
$po_code = $po['po_code'];
$po_description = $po['po_description'];
$category = $po['category'];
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
        // Check if PO code already exists for this course (excluding current PO)
        $check_result = mysqli_query($conn, "SELECT * FROM po WHERE course_id = " . $po['course_id'] . " AND po_code = '$po_code' AND id != $po_id");
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'PO code "' . htmlspecialchars($po_code) . '" already exists for this course.';
        } else {
            // Update PO
            $sql = "UPDATE po SET 
                    po_code = '$po_code', 
                    po_description = '$po_description', 
                    category = '$category', 
                    updated_by = " . $_SESSION['user_id'] . ", 
                    updated_at = NOW() 
                    WHERE id = $po_id";
            
            if (executeQuery($conn, $sql)) {
                // Success - redirect back to PO list
                $_SESSION['success_message'] = 'Program Outcome (PO) updated successfully.';
                header('Location: index.php?course_id=' . $po['course_id']);
                exit();
            } else {
                $error = 'Failed to update Program Outcome. Please try again.';
            }
        }
    }
}

// Set page title
$page_title = "Edit Program Outcome (PO)";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i> Edit Program Outcome (PO)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5><?php echo htmlspecialchars($po['course_name']); ?></h5>
                        <p class="text-muted mb-0">
                            Editing PO: <strong><?php echo htmlspecialchars($po['po_code']); ?></strong>
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="editPOForm">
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
                            <a href="index.php?course_id=<?php echo $po['course_id']; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to PO List
                            </a>
                            <div>
                                <a href="delete.php?id=<?php echo $po_id; ?>" class="btn btn-danger me-2" 
                                   onclick="return confirm('Are you sure you want to delete this PO?');">
                                    <i class="fas fa-trash me-2"></i> Delete
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Program Outcome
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