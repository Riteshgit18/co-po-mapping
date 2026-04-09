<?php
/**
 * CO Management Module
 * 
 * This module handles Course Outcome (CO) management functionality.
 * It can be included by any role that has permission to manage COs.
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

// Get subject details if subject_id is provided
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

// Get COs for the subject
$cos = [];
if ($subject_id > 0) {
    $co_result = mysqli_query($conn, "SELECT * FROM cos WHERE subject_id = $subject_id ORDER BY co_code");
    while ($co = mysqli_fetch_assoc($co_result)) {
        $cos[] = $co;
    }
}

// Set page title
$page_title = "Course Outcome (CO) Management";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-tasks me-2"></i> Course Outcome (CO) Management
                    </h4>
                </div>
                <div class="card-body">
                    <?php if ($subject): ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5><?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?></h5>
                                <p class="text-muted mb-0">
                                    <?php echo htmlspecialchars($subject['course_name'] . ' - ' . $subject['branch_name'] . ' - ' . $subject['semester_name']); ?>
                                </p>
                            </div>
                            <a href="add.php?subject_id=<?php echo $subject_id; ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add New CO
                            </a>
                        </div>

                        <?php if (!empty($cos)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>CO Code</th>
                                            <th>CO Statement</th>
                                            <th>Bloom's Level</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cos as $co): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($co['co_code']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($co['co_statement']); ?></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo htmlspecialchars($co['blooms_level']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="edit.php?id=<?php echo $co['co_id']; ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="delete.php?id=<?php echo $co['co_id']; ?>" class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this CO?');">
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
                                No Course Outcomes (COs) found for this subject.
                                <a href="add.php?subject_id=<?php echo $subject_id; ?>" class="alert-link">Add the first CO</a>.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please select a subject to manage its Course Outcomes (COs).
                        </div>
                        
                        <form method="GET" action="" class="mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="subject_id" class="form-label">Select Subject</label>
                                    <select name="subject_id" id="subject_id" class="form-select" required>
                                        <option value="">-- Choose Subject --</option>
                                        <?php
                                        $subjects_result = mysqli_query($conn, "SELECT s.*, b.branch_name, c.course_name, sem.semester_name 
                                                                      FROM subjects s 
                                                                      JOIN branches b ON s.branch_id = b.branch_id 
                                                                      JOIN courses c ON s.course_id = c.course_id 
                                                                      JOIN semesters sem ON s.semester_id = sem.semester_id 
                                                                      ORDER BY c.course_name, b.branch_name, sem.semester_name, s.subject_name");
                                        while ($subj = mysqli_fetch_assoc($subjects_result)) {
                                            echo '<option value="' . $subj['subject_id'] . '">' . 
                                                 htmlspecialchars($subj['subject_code'] . ' - ' . $subj['subject_name'] . ' - ' . 
                                                 $subj['course_name'] . ' - ' . $subj['branch_name'] . ' - ' . $subj['semester_name']) . 
                                                 '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i> View COs
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="../../teacher/dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>