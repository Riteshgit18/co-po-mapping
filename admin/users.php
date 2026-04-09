<?php
/**
 * Admin Users Management
 * 
 * Page for managing users (Admin, HOD, Teacher).
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to admin only
restrictToRoles(['admin']);

// Get database connection
global $conn;

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    
    // Prevent deleting own account
    if ($userId != getUserId()) {
        $sql = "DELETE FROM users WHERE id = $userId";
        $result = executeQuery($conn, $sql);
        
        if ($result) {
            $_SESSION['success_message'] = "User deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Failed to delete user.";
        }
    } else {
        $_SESSION['error_message'] = "You cannot delete your own account.";
    }
    
    header('Location: users.php');
    exit();
}

// Handle user status toggle
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    $userId = (int)$_GET['toggle_status'];
    
    // Get current status
    $sql = "SELECT is_active FROM users WHERE id = $userId";
    $result = executeQuery($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $newStatus = $row['is_active'] ? 0 : 1;
        
        $sql = "UPDATE users SET is_active = $newStatus WHERE id = $userId";
        $result = executeQuery($conn, $sql);
        
        if ($result) {
            $_SESSION['success_message'] = "User status updated successfully.";
        } else {
            $_SESSION['error_message'] = "Failed to update user status.";
        }
    }
    
    header('Location: users.php');
    exit();
}

// Fetch all users
$sql = "SELECT u.*, c.course_name 
        FROM users u 
        LEFT JOIN courses c ON u.course_id = c.id 
        ORDER BY u.created_at DESC";
$result = executeQuery($conn, $sql);
$users = [];
if ($result) {
    $users = fetchAllRows($result);
}

// Include admin header
$pageTitle = "Manage Users";
include_once 'includes/admin_header.php';

// Display success/error messages
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> ' . $_SESSION['success_message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> ' . $_SESSION['error_message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error_message']);
}
?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-users me-2"></i> Manage Users</h1>
            <p class="mb-0">View, edit, and manage all system users (Admin, HOD, Teacher).</p>
        </div>
        <div>
            <a href="add_user.php" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i> Add New User
            </a>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Users (<?php echo count($users); ?>)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php 
                                        $roleBadgeClass = '';
                                        switch ($user['role']) {
                                            case 'admin': $roleBadgeClass = 'bg-danger'; break;
                                            case 'hod': $roleBadgeClass = 'bg-success'; break;
                                            case 'teacher': $roleBadgeClass = 'bg-info'; break;
                                            default: $roleBadgeClass = 'bg-secondary';
                                        }
                                        ?>
                                        <span class="badge <?php echo $roleBadgeClass; ?>">
                                            <?php echo strtoupper($user['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo $user['course_name'] ? htmlspecialchars($user['course_name']) : '<span class="text-muted">N/A</span>'; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['is_active']): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?toggle_status=<?php echo $user['id']; ?>" class="btn btn-outline-<?php echo $user['is_active'] ? 'warning' : 'success'; ?>" title="<?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                                <i class="fas fa-<?php echo $user['is_active'] ? 'ban' : 'check'; ?>"></i>
                                            </a>
                                            <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete user <?php echo htmlspecialchars($user['username']); ?>?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No users found</h5>
                                        <p class="text-muted">Add your first user using the "Add New User" button.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($users); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Admin Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $adminCount = array_reduce($users, function($carry, $user) {
                                    return $carry + ($user['role'] === 'admin' ? 1 : 0);
                                }, 0);
                                echo $adminCount;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                HOD Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $hodCount = array_reduce($users, function($carry, $user) {
                                    return $carry + ($user['role'] === 'hod' ? 1 : 0);
                                }, 0);
                                echo $hodCount;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Teacher Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $teacherCount = array_reduce($users, function($carry, $user) {
                                    return $carry + ($user['role'] === 'teacher' ? 1 : 0);
                                }, 0);
                                echo $teacherCount;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple search functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add search input
    const cardHeader = document.querySelector('.card-header');
    const searchHtml = `
        <div class="float-end">
            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" class="form-control" placeholder="Search users..." id="userSearch">
                <button class="btn btn-outline-primary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    `;
    
    cardHeader.innerHTML += searchHtml;
    
    // Search functionality
    const searchInput = document.getElementById('userSearch');
    const tableRows = document.querySelectorAll('#usersTable tbody tr');
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>

<?php
// Include admin footer
include_once 'includes/admin_footer.php';
?>