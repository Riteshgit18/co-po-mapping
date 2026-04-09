<?php
/**
 * Homepage - CO-PO-PSO Mapping System
 * This is the landing page with all required sections
 */

// Include header
include_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold">CO-PO-PSO Mapping and Gap Analysis Platform</h1>
                <p class="lead mb-4">A comprehensive web-based academic management system for Outcome Based Education (OBE). Simplify CO-PO-PSO mapping, automate gap analysis, and enhance academic planning with AI-powered insights.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="login.php" class="btn btn-light btn-lg px-4 py-3">
                        <i class="fas fa-sign-in-alt me-2"></i> Login to Dashboard
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="fas fa-info-circle me-2"></i> Explore Features
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="p-4 bg-white rounded-3 shadow">
                    <i class="fas fa-graduation-cap text-primary" style="font-size: 8rem;"></i>
                    <h4 class="mt-3 text-dark">Academic Excellence</h4>
                    <p class="text-muted">Supporting NBA/OBE Accreditation</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why CO-PO Mapping Platform? Section -->
<section id="why" class="section-padding bg-white">
    <div class="container">
        <div class="section-title">
            <h2>Why CO-PO Mapping Platform?</h2>
            <p class="text-muted">Understanding the importance of systematic outcome mapping</p>
        </div>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="info-box">
                    <h4><i class="fas fa-hand-paper text-primary me-2"></i> Reduce Manual Effort</h4>
                    <p class="mb-0">Automates the tedious process of mapping Course Outcomes (CO) to Program Outcomes (PO) and Program Specific Outcomes (PSO), saving hours of manual work for faculty.</p>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="info-box">
                    <h4><i class="fas fa-bullseye text-primary me-2"></i> Improve Accuracy</h4>
                    <p class="mb-0">Minimizes human errors in mapping and ensures consistent, objective mapping based on AI analysis and predefined rules.</p>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="info-box warning">
                    <h4><i class="fas fa-chart-line text-warning me-2"></i> Centralized Management</h4>
                    <p class="mb-0">Provides a single platform for teachers, HODs, and administrators to manage CO, PO, PSO, syllabus, and mapping records across courses and semesters.</p>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="info-box danger">
                    <h4><i class="fas fa-search text-danger me-2"></i> Gap Analysis & Planning</h4>
                    <p class="mb-0">Identifies gaps in outcome coverage and suggests improvement actions, helping departments strengthen their curriculum and meet accreditation standards.</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="lead">This platform is designed to support institutions in implementing Outcome Based Education as per NBA guidelines, making the accreditation process smoother and more data-driven.</p>
        </div>
    </div>
</section>

<!-- Who Defines CO, PO, PSO and PEO? Section -->
<section id="about" class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Who Defines CO, PO, PSO and PEO?</h2>
            <p class="text-muted">Educational roles in outcome definition</p>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3">
                        <i class="fas fa-chalkboard-teacher text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Course Outcomes (CO)</h4>
                    <p class="text-muted">Defined by subject faculty or course teacher based on syllabus, learning objectives, and expected competencies after course completion.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3">
                        <i class="fas fa-university text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Program Outcomes (PO)</h4>
                    <p class="text-muted">Based on NBA/OBE guidelines and program-level academic outcomes defined by the institution/university for the entire program.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3">
                        <i class="fas fa-users-cog text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Program Specific Outcomes (PSO)</h4>
                    <p class="text-muted">Defined by department/HOD with faculty involvement for a specific program or branch, reflecting specialized skills and knowledge.</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="mb-3">
                        <i class="fas fa-bullseye text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Program Educational Objectives (PEO)</h4>
                    <p class="text-muted">Framed by department/institute based on long-term graduate expectations and stakeholder input (industry, alumni, society).</p>
                </div>
            </div>
        </div>
        <div class="alert alert-info mt-4">
            <h5><i class="fas fa-info-circle me-2"></i> NBA Accreditation</h5>
            <p class="mb-0">The National Board of Accreditation (NBA) provides outcome-based accreditation guidelines and framework for program outcome alignment. Our platform helps institutions meet these requirements systematically.</p>
        </div>
    </div>
</section>

<!-- Key Features Section -->
<section id="features" class="section-padding bg-white">
    <div class="container">
        <div class="section-title">
            <h2>Key Features of Our Website</h2>
            <p class="text-muted">Comprehensive tools for academic management</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4>Role-Based Dashboards</h4>
                    <p>Separate interfaces for Admin, HOD, and Teacher with tailored functionalities.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h4>AI-Powered Mapping</h4>
                    <p>Automatic CO-PO and CO-PSO mapping using ChatGPT API with intelligent justification.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h4>Manual Mapping Edit</h4>
                    <p>Teachers can review and edit AI-generated mappings before finalizing.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h4>Gap Analysis</h4>
                    <p>Identify weak or zero mappings and receive actionable insights for improvement.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Improvement Suggestions</h4>
                    <p>Get practical academic activity suggestions to address identified gaps.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h4>Reports & Tables</h4>
                    <p>Generate comprehensive mapping tables, averages, and summary reports.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h4>Syllabus Management</h4>
                    <p>View and manage subject syllabi as per university structure.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h4>PO/PSO Management</h4>
                    <p>Predefined PO sets and HOD-managed PSO for different courses/branches.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h4>Data Storage</h4>
                    <p>Store mapping data year-wise and semester-wise for future reference and analysis.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Login Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="mb-3">Ready to streamline your academic mapping process?</h3>
                <p class="mb-0">Login to access the powerful CO-PO-PSO mapping tools designed for teachers, HODs, and administrators.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="login.php" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-sign-in-alt me-2"></i> Login Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include_once 'includes/footer.php';
?>