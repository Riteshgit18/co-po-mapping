<?php
/**
 * HOD Dashboard
 * 
 * Main dashboard for Head of Department with PSO management and department overview.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to HOD only
restrictToRoles(['hod']);

// Get database connection
global $conn;
$userId = getUserId();

// Get HOD's department and course info
$sql = "SELECT department, course_id FROM users WHERE id = $userId";
$result = executeQuery($conn, $sql);
$hodInfo = fetchSingleRow($result);
$department = $hodInfo['department'] ?? 'Unknown Department';
$courseId = $hodInfo['course_id'] ?? 0;

// Get statistics for dashboard
$stats = [];

// Count PSOs for this department/course
$sql = "SELECT COUNT(*) as count FROM pso WHERE course_id = $courseId";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['total_pso'] = $row['count'] ?? 0;

// Count teachers in same department/course
$sql = "SELECT COUNT(*) as count FROM users WHERE role = 'teacher' AND course_id = $courseId AND is_active = 1";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['department_teachers'] = $row['count'] ?? 0;

// Count subjects in this course
$sql = "SELECT COUNT(*) as count FROM subjects WHERE course_id = $courseId";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['department_subjects'] = $row['count'] ?? 0;

// Count pending mapping reviews (simplified)
$sql = "SELECT COUNT(DISTINCT m.co_id) as count 
        FROM mapping_co_po m 
        JOIN co ON m.co_id = co.id 
        JOIN subjects s ON co.subject_id = s.id 
        WHERE s.course_id = $courseId AND m.mapping_type = 'auto'";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['pending_reviews'] = $row['count'] ?? 0;

// Get recent PSOs
$sql = "SELECT pso_code, pso_description, created_at 
        FROM pso 
        WHERE course_id = $courseId 
        ORDER BY created_at DESC LIMIT 5";
$recentPSOs = executeQuery($conn, $sql);
$psoList = [];
if ($recentPSOs) {
    $psoList = fetchAllRows($recentPSOs);
}

// Include HOD header
$pageTitle = "HOD Dashboard";
include_once 'includes/hod_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-user-graduate me-2"></i> HOD Dashboard</h1>
            <p class="mb-0">Welcome, <?php echo htmlspecialchars(getUserFullName()); ?>! Department: <?php echo htmlspecialchars($department); ?></p>
        </div>
        <div>
            <a href="pso_management.php" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Add PSO
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Department PSOs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_pso']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bullseye fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Department Teachers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['department_teachers']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Department Subjects</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['department_subjects']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Reviews</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['pending_reviews']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bolt me-2"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="pso_management.php" class="btn btn-outline-primary btn-block py-3">
                                <i class="fas fa-bullseye fa-2x mb-2"></i><br>
                                Manage PSOs
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="review_mappings.php" class="btn btn-outline-success btn-block py-3">
                                <i class="fas fa-clipboard-check fa-2x mb-2"></i><br>
                                Review Mappings
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="gap_analysis.php" class="btn btn-outline-info btn-block py-3">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                                Gap Analysis
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="reports.php" class="btn btn-outline-warning btn-block py-3">
                                <i class="fas fa-file-alt fa-2x mb-2"></i><br>
                                View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent PSOs and Activities -->
    <div class="row">
        <!-- Recent PSOs -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bullseye me-2"></i> Recent Program Specific Outcomes (PSOs)</h6>
                    <a href="pso_management.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($psoList)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>PSO Code</th>
                                        <th>Description</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($psoList as $pso): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($pso['pso_code']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $description = htmlspecialchars($pso['pso_description']);
                                                if (strlen($description) > 80) {
                                                    echo substr($description, 0, 80) . '...';
                                                } else {
                                                    echo $description;
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($pso['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="edit_pso.php?id=<?php echo $pso['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="pso_management.php?delete=<?php echo $pso['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirmDelete('Delete this PSO?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No PSOs Found</h5>
                            <p class="text-muted">You haven't created any Program Specific Outcomes yet.</p>
                            <a href="pso_management.php" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i> Create Your First PSO
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Department Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i> Department Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Department</h6>
                        <p class="mb-0"><?php echo htmlspecialchars($department); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Your Role</h6>
                        <p class="mb-0">Head of Department (HOD)</p>
                        <small class="text-muted">You can manage PSOs, review mappings, and analyze gaps.</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Key Responsibilities</h6>
                        <ul class="small mb-0">
                            <li>Define Program Specific Outcomes (PSOs)</li>
                            <li>Review CO-PO-PSO mappings</li>
                            <li>Analyze gaps in outcome coverage</li>
                            <li>Generate department reports</li>
                            <li>Support teachers in mapping process</li>
                        </ul>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <a href="../index.php" class="btn btn-outline-primary btn-sm me-2">
                            <i class="fas fa-home me-1"></i> Website Home
                        </a>
                        <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple functionality for HOD dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Confirm before deleting
    window.confirmDelete = function(message) {
        return confirm(message || 'Are you sure?');
    };
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>

<?php
// Include HOD footer
include_once 'includes/hod_footer.php';
?>