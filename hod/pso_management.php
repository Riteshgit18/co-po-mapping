<?php
/**
 * PSO Management
 * 
 * Page for managing Program Specific Outcomes (PSOs) - HOD only.
 */

// Include session and authentication
require_once '../includes/session.php';
require_once '../includes/db.php';

// Restrict access to HOD only
restrictToRoles(['hod']);

// Get database connection
global $conn;
$userId = getUserId();

// Get HOD's course info
$sql = "SELECT course_id, department FROM users WHERE id = $userId";
$result = executeQuery($conn, $sql);
$hodInfo = fetchSingleRow($result);
$courseId = $hodInfo['course_id'] ?? 0;
$department = $hodInfo['department'] ?? 'Unknown Department';

// Handle PSO deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $psoId = (int)$_GET['delete'];
    
    // Verify PSO belongs to HOD's course
    $checkSql = "SELECT id FROM pso WHERE id = $psoId AND course_id = $courseId";
    $checkResult = executeQuery($conn, $checkSql);
    
    if (mysqli_num_rows($checkResult) > 0) {
        $sql = "DELETE FROM pso WHERE id = $psoId";
        $result = executeQuery($conn, $sql);
        
        if ($result) {
            $_SESSION['success_message'] = "PSO deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Failed to delete PSO. It may be referenced in mappings.";
        }
    } else {
        $_SESSION['error_message'] = "You are not authorized to delete this PSO.";
    }
    
    header('Location: pso_management.php');
    exit();
}

// Handle form submission for adding new PSO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pso'])) {
    $psoCode = sanitize_input($_POST['pso_code'], $conn);
    $psoDescription = sanitize_input($_POST['pso_description'], $conn);
    $branchId = isset($_POST['branch_id']) ? (int)$_POST['branch_id'] : null;
    
    // Validate
    if (empty($psoCode) || empty($psoDescription)) {
        $_SESSION['error_message'] = "Please fill all required fields.";
    } else {
        // Check if PSO code already exists for this course and branch
        $checkSql = "SELECT id FROM pso WHERE pso_code = '$psoCode' AND course_id = $courseId";
        if ($branchId) {
            $checkSql .= " AND branch_id = $branchId";
        } else {
            $checkSql .= " AND branch_id IS NULL";
        }
        
        $checkResult = executeQuery($conn, $checkSql);
        
        if (mysqli_num_rows($checkResult) > 0) {
            $_SESSION['error_message'] = "PSO code '$psoCode' already exists for this " . ($branchId ? 'branch' : 'course') . ".";
        } else {
            $sql = "INSERT INTO pso (pso_code, pso_description, course_id, branch_id, created_by) 
                    VALUES ('$psoCode', '$psoDescription', $courseId, " . ($branchId ? $branchId : 'NULL') . ", $userId)";
            $result = executeQuery($conn, $sql);
            
            if ($result) {
                $_SESSION['success_message'] = "PSO added successfully.";
            } else {
                $_SESSION['error_message'] = "Failed to add PSO.";
            }
        }
    }
    
    header('Location: pso_management.php');
    exit();
}

// Fetch all PSOs for this HOD's course
$sql = "SELECT p.*, b.branch_name 
        FROM pso p 
        LEFT JOIN branches b ON p.branch_id = b.id 
        WHERE p.course_id = $courseId 
        ORDER BY p.branch_id, p.pso_code";
$result = executeQuery($conn, $sql);
$psos = [];
if ($result) {
    $psos = fetchAllRows($result);
}

// Fetch branches for this course
$sql = "SELECT id, branch_name FROM branches WHERE course_id = $courseId ORDER BY branch_name";
$branchesResult = executeQuery($conn, $sql);
$branches = [];
if ($branchesResult) {
    $branches = fetchAllRows($branchesResult);
}

// Include HOD header
$pageTitle = "Manage Program Specific Outcomes";
include_once 'includes/hod_header.php';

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
            <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-bullseye me-2"></i> Manage Program Specific Outcomes (PSOs)</h1>
            <p class="mb-0">Department: <?php echo htmlspecialchars($department); ?></p>
        </div>
    </div>

    <div class="row">
        <!-- Add PSO Form -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-plus-circle me-2"></i> Add New PSO</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="pso_code" class="form-label">PSO Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pso_code" name="pso_code" 
                                   placeholder="e.g., PSO1, PSO2, PSO3" required>
                            <small class="text-muted">Unique code for the PSO</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pso_description" class="form-label">PSO Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="pso_description" name="pso_description" 
                                      rows="4" placeholder="Describe the Program Specific Outcome..." required></textarea>
                            <small class="text-muted">What specific skills/knowledge should graduates of your program have?</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Branch (Optional)</label>
                            <select class="form-control" id="branch_id" name="branch_id">
                                <option value="">Common to all branches</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?php echo $branch['id']; ?>">
                                        <?php echo htmlspecialchars($branch['branch_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Leave blank if PSO applies to all branches in your department</small>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="add_pso" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Add PSO
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- PSO Guidelines -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle me-2"></i> PSO Guidelines</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>What are PSOs?</strong></p>
                    <p class="small mb-2">Program Specific Outcomes are statements that describe what students are expected to know and be able to do upon graduation from a specific program.</p>
                    
                    <p class="small mb-2"><strong>Examples for CSE:</strong></p>
                    <ul class="small mb-0">
                        <li><strong>PSO1:</strong> Design and develop software solutions for real-world problems</li>
                        <li><strong>PSO2:</strong> Apply knowledge of data structures and algorithms</li>
                        <li><strong>PSO3:</strong> Utilize modern tools for software development</li>
                    </ul>
                    
                    <p class="small mt-3 mb-0"><strong>Tip:</strong> PSOs should be specific, measurable, and aligned with industry needs.</p>
                </div>
            </div>
        </div>

        <!-- PSO List -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i> Your Department's PSOs (<?php echo count($psos); ?>)</h6>
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search PSOs..." id="searchPSOs">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="psoTable">
                            <thead>
                                <tr>
                                    <th>PSO Code</th>
                                    <th>Description</th>
                                    <th>Branch</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($psos)): ?>
                                    <?php foreach ($psos as $pso): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-success"><?php echo htmlspecialchars($pso['pso_code']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $description = htmlspecialchars($pso['pso_description']);
                                                if (strlen($description) > 70) {
                                                    echo substr($description, 0, 70) . '...';
                                                    echo '<br><small class="text-muted">' . substr($description, 70, 50) . '...</small>';
                                                } else {
                                                    echo $description;
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($pso['branch_name']): ?>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($pso['branch_name']); ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">All Branches</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($pso['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="edit_pso.php?id=<?php echo $pso['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $pso['id']; ?>" class="btn btn-outline-danger" title="Delete" onclick="return confirmDelete('Delete PSO <?php echo htmlspecialchars($pso['pso_code']); ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="py-5">
                                                <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No Program Specific Outcomes Found</h5>
                                                <p class="text-muted">Add your first PSO using the form on the left.</p>
                                                <p class="small text-muted">PSOs help define the specific skills graduates should have from your program.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- PSO Statistics -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total PSOs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($psos); ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-bullseye fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Branch-Specific</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                        $branchSpecific = array_reduce($psos, function($carry, $pso) {
                                            return $carry + ($pso['branch_id'] ? 1 : 0);
                                        }, 0);
                                        echo $branchSpecific;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-code-branch fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Common PSOs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                        $commonPSOs = count($psos) - $branchSpecific;
                                        echo $commonPSOs;
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-globe fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Export/Import Section -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-download me-2"></i> Export PSOs</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">You can export your PSOs for documentation or import into other systems.</p>
                    <div class="d-flex gap-2">
                        <a href="export_pso.php?format=pdf" class="btn btn-outline-danger">
                            <i class="fas fa-file-pdf me-2"></i> Export as PDF
                        </a>
                        <a href="export_pso.php?format=excel" class="btn btn-outline-success">
                            <i class="fas fa-file-excel me-2"></i> Export as Excel
                        </a>
                        <a href="export_pso.php?format=json" class="btn btn-outline-info">
                            <i class="fas fa-file-code me-2"></i> Export as JSON
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality for PSOs
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchPSOs');
    const tableRows = document.querySelectorAll('#psoTable tbody tr');
    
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
// Include HOD footer
include_once 'includes/hod_footer.php';
?>