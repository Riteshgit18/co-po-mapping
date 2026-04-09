<?php
/**
 * Admin Dashboard
 * 
 * Main dashboard for administrators with overview and quick actions.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to admin only
restrictToRoles(['admin']);

// Get database connection
global $conn;

// Get statistics for dashboard
$stats = [];

// Count users by role
$sql = "SELECT role, COUNT(*) as count FROM users WHERE is_active = 1 GROUP BY role";
$result = executeQuery($conn, $sql);
$roleCounts = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $roleCounts[$row['role']] = $row['count'];
    }
}

$stats['total_users'] = array_sum($roleCounts);
$stats['admin_users'] = $roleCounts['admin'] ?? 0;
$stats['hod_users'] = $roleCounts['hod'] ?? 0;
$stats['teacher_users'] = $roleCounts['teacher'] ?? 0;

// Count courses
$sql = "SELECT COUNT(*) as count FROM courses";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['total_courses'] = $row['count'] ?? 0;

// Count subjects
$sql = "SELECT COUNT(*) as count FROM subjects";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['total_subjects'] = $row['count'] ?? 0;

// Count active mappings
$sql = "SELECT COUNT(DISTINCT co_id) as count FROM mapping_co_po WHERE mapping_value > 0";
$result = executeQuery($conn, $sql);
$row = mysqli_fetch_assoc($result);
$stats['active_mappings'] = $row['count'] ?? 0;

// Get recent activities (simplified)
$sql = "SELECT u.full_name, u.role, r.report_type, r.generated_at 
        FROM reports r 
        JOIN users u ON r.generated_by = u.id 
        ORDER BY r.generated_at DESC LIMIT 5";
$recentActivities = executeQuery($conn, $sql);
$activities = [];
if ($recentActivities) {
    $activities = fetchAllRows($recentActivities);
}

// Include admin header
$pageTitle = "Admin Dashboard";
include_once 'includes/admin_header.php';
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard</h1>
            <p class="mb-0">Welcome back, <?php echo htmlspecialchars(getUserFullName()); ?>! Here's what's happening with your system.</p>
        </div>
        <div>
            <a href="users.php" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i> Add New User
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
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_users']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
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
                                Total Courses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_courses']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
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
                                Total Subjects</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_subjects']; ?></div>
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
                                Active Mappings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['active_mappings']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-project-diagram fa-2x text-gray-300"></i>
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
                            <a href="users.php" class="btn btn-outline-primary btn-block py-3">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                Manage Users
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="courses.php" class="btn btn-outline-success btn-block py-3">
                                <i class="fas fa-book fa-2x mb-2"></i><br>
                                Manage Courses
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="subjects.php" class="btn btn-outline-info btn-block py-3">
                                <i class="fas fa-book-open fa-2x mb-2"></i><br>
                                Manage Subjects
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="po_management.php" class="btn btn-outline-warning btn-block py-3">
                                <i class="fas fa-bullseye fa-2x mb-2"></i><br>
                                Manage POs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history me-2"></i> Recent Activities</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Activity</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($activities)): ?>
                                    <?php foreach ($activities as $activity): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($activity['full_name']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $activity['role'] === 'admin' ? 'danger' : 
                                                           ($activity['role'] === 'hod' ? 'success' : 'info'); 
                                                ?>">
                                                    <?php echo strtoupper($activity['role']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                $reportType = $activity['report_type'];
                                                $activityText = "Generated " . str_replace('_', ' ', $reportType) . " report";
                                                echo htmlspecialchars($activityText);
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $time = strtotime($activity['generated_at']);
                                                echo date('M d, H:i', $time);
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <i class="fas fa-info-circle me-2"></i> No recent activities found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Distribution -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-pie me-2"></i> User Distribution</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4">
                        <canvas id="userDistributionChart" width="100%" height="200"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-primary"></i> Admin (<?php echo $stats['admin_users']; ?>)
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> HOD (<?php echo $stats['hod_users']; ?>)
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-info"></i> Teacher (<?php echo $stats['teacher_users']; ?>)
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// User Distribution Pie Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('userDistributionChart').getContext('2d');
    const userDistributionChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Admin', 'HOD', 'Teacher'],
            datasets: [{
                data: [
                    <?php echo $stats['admin_users']; ?>,
                    <?php echo $stats['hod_users']; ?>,
                    <?php echo $stats['teacher_users']; ?>
                ],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>

<?php
// Include admin footer
include_once 'includes/admin_footer.php';
?>