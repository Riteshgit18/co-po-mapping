<?php
/**
 * Teacher Dashboard
 * 
 * Main dashboard for teachers with CO management and mapping tools.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to teacher only
restrictToRoles(['teacher']);

// Get database connection
global $conn;
$userId = getUserId();

// Get teacher's course info
$sql = "SELECT course_id FROM users WHERE id = $userId";
$result = executeQuery($conn, $sql);
$teacherInfo = fetchSingleRow($result);
$courseId = $teacherInfo['course_id'] ?? 0;

// Get statistics for dashboard
$stats = [];

// Count COs created by this teacher
$sql = "SELECT COUNT(*) as count FROM co WHERE created_by = $userId";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['total_cos'] = $row['count'] ?? 0;

// Count subjects assigned to this teacher (simplified - assuming teacher can access all subjects in their course)
$sql = "SELECT COUNT(*) as count FROM subjects WHERE course_id = $courseId";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['available_subjects'] = $row['count'] ?? 0;

// Count mappings created by this teacher
$sql = "SELECT COUNT(*) as count FROM mapping_co_po WHERE mapped_by = $userId";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['total_mappings'] = $row['count'] ?? 0;

// Count pending actions (subjects without COs)
$sql = "SELECT COUNT(DISTINCT s.id) as count 
        FROM subjects s 
        LEFT JOIN co ON s.id = co.subject_id AND co.created_by = $userId 
        WHERE s.course_id = $courseId AND co.id IS NULL";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['pending_subjects'] = $row['count'] ?? 0;

// Get recent COs
$sql = "SELECT co.co_code, co.co_description, s.subject_name, co.created_at 
        FROM co 
        JOIN subjects s ON co.subject_id = s.id 
        WHERE co.created_by = $userId 
        ORDER BY co.created_at DESC LIMIT 5";
$recentCOs = executeQuery($conn, $sql);
$coList = [];
if ($recentCOs) {
    $coList = fetchAllRows($recentCOs);
}

// Include teacher header
$pageTitle = "Teacher Dashboard";
include_once 'includes/teacher_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chalkboard-teacher me-2"></i> Teacher Dashboard</h1>
            <p class="mb-0">Welcome, <?php echo htmlspecialchars(getUserFullName()); ?>! Manage your Course Outcomes and mappings.</p>
        </div>
        <div>
            <a href="co_management.php" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Add CO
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
                                Your COs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_cos']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list-alt fa-2x text-gray-300"></i>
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
                                Available Subjects</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['available_subjects']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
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
                                Total Mappings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_mappings']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-project-diagram fa-2x text-gray-300"></i>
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
                                Pending Actions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['pending_subjects']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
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
                            <a href="co_management.php" class="btn btn-outline-primary btn-block py-3">
                                <i class="fas fa-list-alt fa-2x mb-2"></i><br>
                                Manage COs
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="select_subject.php" class="btn btn-outline-success btn-block py-3">
                                <i class="fas fa-book fa-2x mb-2"></i><br>
                                Select Subject
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="auto_mapping.php" class="btn btn-outline-info btn-block py-3">
                                <i class="fas fa-robot fa-2x mb-2"></i><br>
                                Auto Mapping
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="gap_analysis.php" class="btn btn-outline-warning btn-block py-3">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                                Gap Analysis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent COs and Quick Guide -->
    <div class="row">
        <!-- Recent COs -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list-alt me-2"></i> Your Recent Course Outcomes (COs)</h6>
                    <a href="co_management.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($coList)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>CO Code</th>
                                        <th>Description</th>
                                        <th>Subject</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($coList as $co): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($co['co_code']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $description = htmlspecialchars($co['co_description']);
                                                if (strlen($description) > 60) {
                                                    echo substr($description, 0, 60) . '...';
                                                } else {
                                                    echo $description;
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($co['subject_name']); ?></td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($co['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="edit_co.php?id=<?php echo $co['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="map_co.php?co_id=<?php echo $co['id']; ?>" class="btn btn-outline-success" title="Map">
                                                        <i class="fas fa-project-diagram"></i>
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
                            <i class="fas fa-list-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Course Outcomes Found</h5>
                            <p class="text-muted">You haven't created any Course Outcomes yet.</p>
                            <a href="co_management.php" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i> Create Your First CO
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Teacher Guide -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i> Teacher's Guide</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Workflow</h6>
                        <ol class="small mb-0">
                            <li>Select a subject from your course</li>
                            <li>Create Course Outcomes (COs) for the subject</li>
                            <li>Use Auto Mapping to generate CO-PO-PSO mappings</li>
                            <li>Review and edit mappings as needed</li>
                            <li>Save final mappings for reporting</li>
                            <li>Check gap analysis for improvement suggestions</li>
                        </ol>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Mapping Scale</h6>
                        <ul class="small mb-0">
                            <li><strong>0:</strong> No correlation</li>
                            <li><strong>1:</strong> Low correlation</li>
                            <li><strong>2:</strong> Moderate correlation</li>
                            <li><strong>3:</strong> High correlation</li>
                        </ul>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">Need Help?</h6>
                        <p class="small mb-0">Contact your HOD or system administrator for assistance with CO creation or mapping.</p>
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
// Simple functionality for teacher dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Quick action buttons animation
    const quickActionButtons = document.querySelectorAll('.btn-block');
    quickActionButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

<?php
// Include teacher footer
include_once 'includes/teacher_footer.php';
?>