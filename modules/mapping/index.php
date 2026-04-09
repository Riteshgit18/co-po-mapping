<?php
/**
 * Mapping Module
 * 
 * This module handles CO-PO and CO-PSO mapping functionality.
 * It can be included by any role that has permission to manage mappings.
 */

// Include necessary files
require_once '../../includes/session.php';
require_once '../../includes/db.php';

// Check if user is logged in and has permission
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hod', 'teacher'])) {
    header('Location: ../../login.php');
    exit();
}

// Get filter parameters
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : 0;
$semester_id = isset($_GET['semester_id']) ? (int)$_GET['semester_id'] : 0;
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$mapping_type = isset($_GET['mapping_type']) ? $_GET['mapping_type'] : 'co_po';

// Get courses for filter dropdown
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");

// Get branches for filter dropdown
$branches_query = "SELECT * FROM branches";
if ($course_id > 0) {
    $branches_query .= " WHERE course_id = $course_id";
}
$branches = mysqli_query($conn, $branches_query);

// Get semesters for filter dropdown
$semesters_query = "SELECT * FROM semesters";
if ($course_id > 0) {
    $semesters_query .= " WHERE course_id = $course_id";
}
$semesters = mysqli_query($conn, $semesters_query);

// Get subjects for filter dropdown
$subjects_query = "SELECT s.*, b.branch_name, c.course_name, sem.semester_name 
                  FROM subjects s 
                  JOIN branches b ON s.branch_id = b.branch_id 
                  JOIN courses c ON s.course_id = c.course_id 
                  JOIN semesters sem ON s.semester_id = sem.semester_id 
                  WHERE 1=1";
if ($course_id > 0) {
    $subjects_query .= " AND s.course_id = $course_id";
}
if ($branch_id > 0) {
    $subjects_query .= " AND s.branch_id = $branch_id";
}
if ($semester_id > 0) {
    $subjects_query .= " AND s.semester_id = $semester_id";
}
$subjects = mysqli_query($conn, $subjects_query);

// Get CO-PO mapping data
$co_po_mapping = [];
$cos = [];
$pos = [];

if ($subject_id > 0) {
    // Get COs for the selected subject
    $cos_result = mysqli_query($conn, "SELECT * FROM cos WHERE subject_id = $subject_id ORDER BY co_code");
    while ($co = mysqli_fetch_assoc($cos_result)) {
        $cos[] = $co;
    }
    
    // Get POs
    $pos_result = mysqli_query($conn, "SELECT * FROM po ORDER BY po_code");
    while ($po = mysqli_fetch_assoc($pos_result)) {
        $pos[] = $po;
    }
    
    // Get CO-PO mappings
    $mapping_result = mysqli_query($conn, "SELECT * FROM mapping_co_po WHERE subject_id = $subject_id");
    while ($mapping = mysqli_fetch_assoc($mapping_result)) {
        $co_po_mapping[$mapping['co_id']][$mapping['po_id']] = $mapping['mapping_level'];
    }
}

// Get CO-PSO mapping data
$co_pso_mapping = [];
$psos = [];

if ($subject_id > 0) {
    // Get PSOs for the selected course/branch
    $psos_result = mysqli_query($conn, "SELECT * FROM pso WHERE course_id = (SELECT course_id FROM subjects WHERE subject_id = $subject_id) AND branch_id = (SELECT branch_id FROM subjects WHERE subject_id = $subject_id) ORDER BY pso_code");
    while ($pso = mysqli_fetch_assoc($psos_result)) {
        $psos[] = $pso;
    }
    
    // Get CO-PSO mappings
    $mapping_result = mysqli_query($conn, "SELECT * FROM mapping_co_pso WHERE subject_id = $subject_id");
    while ($mapping = mysqli_fetch_assoc($mapping_result)) {
        $co_pso_mapping[$mapping['co_id']][$mapping['pso_id']] = $mapping['mapping_level'];
    }
}

// Function to get color class for mapping level
function getMappingColorClass($level) {
    switch ($level) {
        case 3: return 'bg-success';
        case 2: return 'bg-warning';
        case 1: return 'bg-info';
        case 0: return 'bg-secondary';
        default: return 'bg-light';
    }
}

// Set page title
$page_title = "CO-PO and CO-PSO Mapping";
include '../../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-project-diagram me-2"></i> CO-PO and CO-PSO Mapping
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="course_id" class="form-label">Course</label>
                                <select name="course_id" id="course_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Courses</option>
                                    <?php mysqli_data_seek($courses, 0); ?>
                                    <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="branch_id" class="form-label">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Branches</option>
                                    <?php mysqli_data_seek($branches, 0); ?>
                                    <?php while ($branch = mysqli_fetch_assoc($branches)): ?>
                                        <option value="<?php echo $branch['branch_id']; ?>" <?php echo $branch_id == $branch['branch_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($branch['branch_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="semester_id" class="form-label">Semester</label>
                                <select name="semester_id" id="semester_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Semesters</option>
                                    <?php mysqli_data_seek($semesters, 0); ?>
                                    <?php while ($semester = mysqli_fetch_assoc($semesters)): ?>
                                        <option value="<?php echo $semester['semester_id']; ?>" <?php echo $semester_id == $semester['semester_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($semester['semester_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="subject_id" class="form-label">Subject</label>
                                <select name="subject_id" id="subject_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">Select Subject</option>
                                    <?php mysqli_data_seek($subjects, 0); ?>
                                    <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                                        <option value="<?php echo $subject['subject_id']; ?>" <?php echo $subject_id == $subject['subject_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </form>

                    <?php if ($subject_id > 0): ?>
                        <!-- Mapping Type Tabs -->
                        <ul class="nav nav-tabs mb-4" id="mappingTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $mapping_type == 'co_po' ? 'active' : ''; ?>" 
                                        id="co-po-tab" data-bs-toggle="tab" data-bs-target="#co-po" type="button" role="tab">
                                    CO-PO Mapping
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $mapping_type == 'co_pso' ? 'active' : ''; ?>" 
                                        id="co-pso-tab" data-bs-toggle="tab" data-bs-target="#co-pso" type="button" role="tab">
                                    CO-PSO Mapping
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" 
                                        id="ai-mapping-tab" data-bs-toggle="tab" data-bs-target="#ai-mapping" type="button" role="tab">
                                    AI-Powered Mapping
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="mappingTabsContent">
                            <!-- CO-PO Mapping Tab -->
                            <div class="tab-pane fade <?php echo $mapping_type == 'co_po' ? 'show active' : ''; ?>" id="co-po" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>CO-PO Mapping Table</h5>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMappingModal">
                                        <i class="fas fa-plus me-2"></i> Add Mapping
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>CO \ PO</th>
                                                <?php foreach ($pos as $po): ?>
                                                    <th class="text-center"><?php echo htmlspecialchars($po['po_code']); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cos as $co): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($co['co_code']); ?></strong><br>
                                                        <small><?php echo htmlspecialchars($co['co_statement']); ?></small>
                                                    </td>
                                                    <?php foreach ($pos as $po): ?>
                                                        <td class="text-center">
                                                            <?php 
                                                            $level = isset($co_po_mapping[$co['co_id']][$po['id']]) ? 
                                                                    $co_po_mapping[$co['co_id']][$po['id']] : 0;
                                                            ?>
                                                            <span class="badge <?php echo getMappingColorClass($level); ?>">
                                                                <?php echo $level; ?>
                                                            </span>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Mapping Level Legend:</h6>
                                    <div class="d-flex gap-3">
                                        <span><span class="badge bg-secondary">0</span> No Mapping</span>
                                        <span><span class="badge bg-info">1</span> Low</span>
                                        <span><span class="badge bg-warning">2</span> Medium</span>
                                        <span><span class="badge bg-success">3</span> High</span>
                                    </div>
                                </div>
                            </div>

                            <!-- CO-PSO Mapping Tab -->
                            <div class="tab-pane fade <?php echo $mapping_type == 'co_pso' ? 'show active' : ''; ?>" id="co-pso" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>CO-PSO Mapping Table</h5>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMappingModal">
                                        <i class="fas fa-plus me-2"></i> Add Mapping
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>CO \ PSO</th>
                                                <?php foreach ($psos as $pso): ?>
                                                    <th class="text-center"><?php echo htmlspecialchars($pso['pso_code']); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cos as $co): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($co['co_code']); ?></strong><br>
                                                        <small><?php echo htmlspecialchars($co['co_statement']); ?></small>
                                                    </td>
                                                    <?php foreach ($psos as $pso): ?>
                                                        <td class="text-center">
                                                            <?php 
                                                            $level = isset($co_pso_mapping[$co['co_id']][$pso['id']]) ? 
                                                                    $co_pso_mapping[$co['co_id']][$pso['id']] : 0;
                                                            ?>
                                                            <span class="badge <?php echo getMappingColorClass($level); ?>">
                                                                <?php echo $level; ?>
                                                            </span>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    <h6>Mapping Level Legend:</h6>
                                    <div class="d-flex gap-3">
                                        <span><span class="badge bg-secondary">0</span> No Mapping</span>
                                        <span><span class="badge bg-info">1</span> Low</span>
                                        <span><span class="badge bg-warning">2</span> Medium</span>
                                        <span><span class="badge bg-success">3</span> High</span>
                                    </div>
                                </div>
                            </div>

                            <!-- AI-Powered Mapping Tab -->
                            <div class="tab-pane fade" id="ai-mapping" role="tabpanel">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">AI-Powered Mapping Assistant</h5>
                                    </div>
                                    <div class="card-body">
                                        <p>Use our AI-powered mapping assistant to suggest CO-PO and CO-PSO mappings based on the content of your course outcomes and program outcomes.</p>
                                        
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            The AI assistant analyzes the text of your COs and POs/PSOs to suggest appropriate mapping levels. You can review and modify these suggestions before applying them.
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary" id="generateAIMapping">
                                                <i class="fas fa-magic me-2"></i> Generate AI Suggestions
                                            </button>
                                            <button class="btn btn-success" id="applyAIMapping" disabled>
                                                <i class="fas fa-check me-2"></i> Apply All Suggestions
                                            </button>
                                        </div>
                                        
                                        <div id="aiMappingResults" class="mt-4" style="display: none;">
                                            <h6>AI Suggestions:</h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>CO</th>
                                                            <th>PO/PSO</th>
                                                            <th>Suggested Level</th>
                                                            <th>Confidence</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="aiMappingTableBody">
                                                        <!-- AI suggestions will be populated here -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Please select a subject to view mapping tables.
                        </div>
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

<!-- Add Mapping Modal -->
<div class="modal fade" id="addMappingModal" tabindex="-1" aria-labelledby="addMappingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMappingModalLabel">Add New Mapping</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addMappingForm">
                    <div class="mb-3">
                        <label for="mappingType" class="form-label">Mapping Type</label>
                        <select class="form-select" id="mappingType" name="mapping_type" required>
                            <option value="co_po">CO-PO Mapping</option>
                            <option value="co_pso">CO-PSO Mapping</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="coSelect" class="form-label">Course Outcome (CO)</label>
                        <select class="form-select" id="coSelect" name="co_id" required>
                            <option value="">-- Select CO --</option>
                            <?php foreach ($cos as $co): ?>
                                <option value="<?php echo $co['co_id']; ?>"><?php echo htmlspecialchars($co['co_code'] . ': ' . substr($co['co_statement'], 0, 50) . '...'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="targetSelect" class="form-label">Program Outcome (PO) / Program Specific Outcome (PSO)</label>
                        <select class="form-select" id="targetSelect" name="target_id" required>
                            <option value="">-- Select PO/PSO --</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="mappingLevel" class="form-label">Mapping Level</label>
                        <select class="form-select" id="mappingLevel" name="mapping_level" required>
                            <option value="0">0 - No Mapping</option>
                            <option value="1">1 - Low</option>
                            <option value="2">2 - Medium</option>
                            <option value="3">3 - High</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveMapping">Save Mapping</button>
            </div>
        </div>
    </div>
</div>

<script>
// Update target options based on mapping type
document.getElementById('mappingType').addEventListener('change', function() {
    const mappingType = this.value;
    const targetSelect = document.getElementById('targetSelect');
    
    // Clear existing options
    targetSelect.innerHTML = '<option value="">-- Select PO/PSO --</option>';
    
    if (mappingType === 'co_po') {
        // Add PO options
        <?php foreach ($pos as $po): ?>
        const option = document.createElement('option');
        option.value = '<?php echo $po['id']; ?>';
        option.textContent = '<?php echo htmlspecialchars($po['po_code'] . ': ' . substr($po['po_description'], 0, 50) . '...'); ?>';
        targetSelect.appendChild(option);
        <?php endforeach; ?>
    } else if (mappingType === 'co_pso') {
        // Add PSO options
        <?php foreach ($psos as $pso): ?>
        const option = document.createElement('option');
        option.value = '<?php echo $pso['id']; ?>';
        option.textContent = '<?php echo htmlspecialchars($pso['pso_code'] . ': ' . substr($pso['pso_statement'], 0, 50) . '...'); ?>';
        targetSelect.appendChild(option);
        <?php endforeach; ?>
    }
});

// Save mapping
document.getElementById('saveMapping').addEventListener('click', function() {
    const form = document.getElementById('addMappingForm');
    const formData = new FormData(form);
    
    // In a real implementation, this would make an AJAX call to save the mapping
    alert('Mapping saved successfully. This would update the database in a real implementation.');
    
    // Close modal and refresh page
    const modal = bootstrap.Modal.getInstance(document.getElementById('addMappingModal'));
    modal.hide();
    location.reload();
});

// Generate AI mapping suggestions
document.getElementById('generateAIMapping').addEventListener('click', function() {
    const button = this;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Generating...';
    
    // Simulate AI processing
    setTimeout(function() {
        // Show results
        document.getElementById('aiMappingResults').style.display = 'block';
        
        // Populate table with sample suggestions
        const tableBody = document.getElementById('aiMappingTableBody');
        tableBody.innerHTML = '';
        
        // Add sample suggestions
        const suggestions = [
            {co: 'CO1', target: 'PO1', level: 3, confidence: 'High'},
            {co: 'CO1', target: 'PO2', level: 2, confidence: 'Medium'},
            {co: 'CO2', target: 'PO1', level: 1, confidence: 'Low'},
            {co: 'CO2', target: 'PO3', level: 3, confidence: 'High'},
        ];
        
        suggestions.forEach(function(suggestion) {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${suggestion.co}</td>
                <td>${suggestion.target}</td>
                <td><span class="badge ${getMappingColorClass(suggestion.level)}">${suggestion.level}</span></td>
                <td>${suggestion.confidence}</td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="applySuggestion(this)">
                        <i class="fas fa-check"></i> Apply
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });
        
        // Enable apply button
        document.getElementById('applyAIMapping').disabled = false;
        
        // Reset button
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-magic me-2"></i> Generate AI Suggestions';
    }, 2000);
});

// Apply all AI suggestions
document.getElementById('applyAIMapping').addEventListener('click', function() {
    if (confirm('Are you sure you want to apply all AI suggestions? This will replace existing mappings.')) {
        alert('All AI suggestions applied successfully. This would update the database in a real implementation.');
        location.reload();
    }
});

// Apply individual suggestion
function applySuggestion(button) {
    const row = button.closest('tr');
    const cells = row.querySelectorAll('td');
    
    // Update button to show applied
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-check"></i> Applied';
    button.classList.remove('btn-success');
    button.classList.add('btn-secondary');
    
    // In a real implementation, this would make an AJAX call to save the individual mapping
}

function getMappingColorClass(level) {
    switch (level) {
        case 3: return 'bg-success';
        case 2: return 'bg-warning';
        case 1: return 'bg-info';
        case 0: return 'bg-secondary';
        default: return 'bg-light';
    }
}
</script>

<?php include '../../includes/footer.php'; ?>