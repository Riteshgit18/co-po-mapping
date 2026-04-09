<?php
/**
 * PSO Management Module
 * 
 * This module handles Program Specific Outcome (PSO) management functionality.
 * It can be included by any role that has permission to manage PSOs.
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod'])) {
    header('Location: ../../login.php');
    exit();
}

// Get filter parameters
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;

// Get courses for filter dropdown
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");

// Get branches for filter dropdown
$branches_query = "SELECT * FROM branches";
if ($course_id > 0) {
    $branches_query .= " WHERE course_id = $course_id";
}
$branches = mysqli_query($conn, $branches_query);

// Get PSOs for the selected course/branch
$psos = [];

if ($course_id > 0 && $branch_id > 0) {
    $pso_result = mysqli_query($conn, "SELECT * FROM pso WHERE course_id = $course_id AND branch_id = $branch_id ORDER BY pso_code");
    while ($pso = mysqli_fetch_assoc($pso_result)) {
        $psos[] = $pso;
    }
}

// Set page title
$page_title = "Program Specific Outcome (PSO) Management";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-award me-2"></i> Program Specific Outcome (PSO) Management
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="course_id" class="form-label">Course</label>
                                <select name="course_id" id="course_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Choose Course --</option>
                                    <?php mysqli_data_seek($courses, 0); ?>
                                    <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="branch_id" class="form-label">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Choose Branch --</option>
                                    <?php mysqli_data_seek($branches, 0); ?>
                                    <?php while ($branch = mysqli_fetch_assoc($branches)): ?>
                                        <option value="<?php echo $branch['branch_id']; ?>" <?php echo $branch_id == $branch['branch_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($branch['branch_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </form>

                    <?php if ($course_id > 0 && $branch_id > 0): ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5><?php 
                                $course_result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = $course_id");
                                $course = mysqli_fetch_assoc($course_result);
                                echo htmlspecialchars($course['course_name'] . ' - ' . 
                                $branch_result = mysqli_query($conn, "SELECT * FROM branches WHERE branch_id = $branch_id");
                                $branch = mysqli_fetch_assoc($branch_result);
                                echo htmlspecialchars($branch['branch_name']); 
                                ?></h5>
                            </div>
                            <a href="add.php?course_id=<?php echo $course_id; ?>&branch_id=<?php echo $branch_id; ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add New PSO
                            </a>
                        </div>

                        <?php if (!empty($psos)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>PSO Code</th>
                                            <th>PSO Statement</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($psos as $pso): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($pso['pso_code']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($pso['pso_statement']); ?></td>
                                                <td>
                                                    <a href="edit.php?id=<?php echo $pso['id']; ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?php echo $pso['id']; ?>" class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this PSO?');">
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
                                No Program Specific Outcomes (PSOs) found for this course and branch.
                                <a href="add.php?course_id=<?php echo $course_id; ?>&branch_id=<?php echo $branch_id; ?>" class="alert-link">Add a first PSO</a>.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please select a course and branch to manage its Program Specific Outcomes (PSOs).
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="../../hod/dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>