<?php
/**
 * Admin Program Outcomes Management
 */
require_once '../includes/session.php';
require_once '../includes/db.php';
restrictToRoles(['admin']);

$pageTitle = "Manage Program Outcomes";
include 'includes/admin_header.php';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    executeQuery($conn, "DELETE FROM po WHERE id = $id");
    $_SESSION['success_message'] = "PO deleted.";
    header('Location: po_management.php');
    exit;
}

// Get filter course
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

$courses = fetchAllRows(executeQuery($conn, "SELECT id, course_name FROM courses ORDER BY course_name"));

$sql = "SELECT po.*, c.course_name FROM po LEFT JOIN courses c ON po.course_id = c.id WHERE 1=1";
if ($course_id) $sql .= " AND po.course_id = $course_id";
$sql .= " ORDER BY c.course_name, po.po_code";
$pos = fetchAllRows(executeQuery($conn, $sql));
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3"><i class="fas fa-bullseye"></i> Manage Program Outcomes</h1>
        <a href="add_po.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New PO</a>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success_message'] ?></div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <!-- Filter by course -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label>Filter by Course</label>
                    <select name="course_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($course_id == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['course_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Code</th><th>Description</th><th>Course</th><th>Category</th><th>Actions</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pos as $po): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($po['po_code']) ?></strong></td>
                            <td><?= htmlspecialchars(substr($po['po_description'], 0, 100)) ?>...</td>
                            <td><?= htmlspecialchars($po['course_name']) ?></td>
                            <td><?= htmlspecialchars($po['category']) ?></td>
                            <td>
                                <a href="edit_po.php?id=<?= $po['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?= $po['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this PO?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>