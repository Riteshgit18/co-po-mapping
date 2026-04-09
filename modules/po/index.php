<?php
/**
 * PO Management Module
 * 
 * This module handles Program Outcome (PO) management functionality.
 * It can be included by any role that has permission to manage POs.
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

// Get course details if course_id is provided
$course = null;
if ($course_id > 0) {
    $course_result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = $course_id");
    if ($course_result && mysqli_num_rows($course_result) > 0) {
        $course = mysqli_fetch_assoc($course_result);
    }
}

// Get POs for the course
$pos = [];
if ($course_id > 0) {
    $po_result = mysqli_query($conn, "SELECT * FROM po WHERE course_id = $course_id ORDER BY po_code");
    while ($po = mysqli_fetch_assoc($po_result)) {
        $pos[] = $po;
    }
}

// Set page title
$page_title = "Program Outcome (PO) Management";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i> Program Outcome (PO) Management
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($course): ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5><?php echo htmlspecialchars($course['course_name']); ?></h5>
                                <p class="text-muted mb-0">
                                    Duration: <?php echo htmlspecialchars($course['duration_years']); ?> years
                                </p>
                            </div>
                            <a href="add.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add New PO
                            </a>
                        </div>

                        <?php if (!empty($pos)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>PO Code</th>
                                            <th>PO Description</th>
                                            <th>Category</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pos as $po): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($po['po_code']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($po['po_description']); ?></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo htmlspecialchars($po['category']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="edit.php?id=<?php echo $po['id']; ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?php echo $po['id']; ?>" class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this PO?');">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No Program Outcomes (POs) found for this course.
                                <a href="add.php?course_id=<?php echo $course_id; ?>" class="alert-link">Add a first PO</a>.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please select a course to manage its Program Outcomes (POs).
                        </div>
                        
                        <form method="GET" action="" class="mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="course_id" class="form-label">Select Course</label>
                                    <select name="course_id" id="course_id" class="form-select" required>
                                        <option value="">-- Choose Course --</option>
                                        <?php
                                        $courses_result = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");
                                        while ($c = mysqli_fetch_assoc($courses_result)) {
                                            echo '<option value="' . $c['course_id'] . '">' . htmlspecialchars($c['course_name']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i> View POs
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="../../admin/dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>