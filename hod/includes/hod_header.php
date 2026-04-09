<?php
/**
 * HOD Header
 * 
 * Header file for HOD panel pages.
 */

// Check if page title is set
if (!isset($pageTitle)) {
    $pageTitle = "HOD Panel";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - CO-PO-PSO HOD</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <!-- HOD Custom CSS -->
    <style>
        .hod-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            z-index: 100;
            background: linear-gradient(180deg, #1cc88a 0%, #2c3e50 100%);
            color: white;
            padding-top: 20px;
            transition: all 0.3s;
        }
        
        .hod-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 0;
            transition: all 0.3s;
        }
        
        .hod-sidebar .nav-link:hover,
        .hod-sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #f39c12;
        }
        
        .hod-sidebar .nav-link i {
            width: 25px;
            text-align: center;
        }
        
        .hod-main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        
        .hod-navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
            margin-left: 250px;
        }
        
        @media (max-width: 768px) {
            .hod-sidebar {
                margin-left: -250px;
            }
            
            .hod-main-content,
            .hod-navbar {
                margin-left: 0;
            }
            
            .hod-sidebar.active {
                margin-left: 0;
            }
        }
        
        .hod-sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .hod-user-info {
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        
        .hod-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="hod-sidebar d-flex flex-column">
        <!-- Brand -->
        <div class="hod-sidebar-brand">
            <h4 class="mb-0">
                <i class="fas fa-user-graduate me-2"></i>
                <strong>HOD Panel</strong>
            </h4>
            <small class="text-white-50">Head of Department</small>
        </div>
        
        <!-- Navigation -->
        <nav class="nav flex-column flex-grow-1">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            
            <div class="nav-link text-white-50 small mt-3">PSO MANAGEMENT</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pso_management.php' ? 'active' : ''; ?>" href="pso_management.php">
                <i class="fas fa-bullseye"></i> Manage PSOs
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add_pso.php' ? 'active' : ''; ?>" href="add_pso.php">
                <i class="fas fa-plus-circle"></i> Add PSO
            </a>
            
            <div class="nav-link text-white-50 small mt-3">MAPPING REVIEW</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'review_mappings.php' ? 'active' : ''; ?>" href="review_mappings.php">
                <i class="fas fa-clipboard-check"></i> Review Mappings
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mapping_reports.php' ? 'active' : ''; ?>" href="mapping_reports.php">
                <i class="fas fa-project-diagram"></i> Mapping Reports
            </a>
            
            <div class="nav-link text-white-50 small mt-3">ANALYSIS & REPORTS</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gap_analysis.php' ? 'active' : ''; ?>" href="gap_analysis.php">
                <i class="fas fa-chart-bar"></i> Gap Analysis
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                <i class="fas fa-file-alt"></i> Department Reports
            </a>
            
            <div class="nav-link text-white-50 small mt-3">SYSTEM</div>
            <a class="nav-link" href="../index.php" target="_blank">
                <i class="fas fa-home"></i> View Website
            </a>
            <a class="nav-link" href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
        
        <!-- User Info -->
        <div class="hod-user-info">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-user-circle fa-2x"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-0"><?php echo htmlspecialchars(getUserFullName()); ?></h6>
                    <small class="text-white-50">Head of Department</small>
                    <div class="mt-1">
                        <span class="hod-badge">
                            <i class="fas fa-building me-1"></i>
                            <?php 
                            // Display department from session
                            echo isset($_SESSION['department']) ? htmlspecialchars($_SESSION['department']) : 'Department';
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Navbar -->
    <nav class="hod-navbar">
        <div class="container-fluid">
            <button class="btn btn-outline-success d-md-none" id="hodSidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="d-flex align-items-center">
                <span class="me-3 d-none d-md-block">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <?php echo date('l, F j, Y'); ?>
                </span>
                <div class="dropdown">
                    <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-graduate me-2"></i> <?php echo htmlspecialchars(getUserFullName()); ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="hod-main-content">