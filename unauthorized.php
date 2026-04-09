<?php
/**
 * Unauthorized Access Page
 * 
 * This page is displayed when a user tries to access a resource
 * for which they don't have proper permissions.
 */

include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i> Access Denied
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-ban text-danger" style="font-size: 4rem;"></i>
                        <h3 class="mt-3">Unauthorized Access</h3>
                        <p class="text-muted">You don't have permission to access this resource.</p>
                        
                        <?php if (isLoggedIn()): ?>
                            <div class="mt-4">
                                <p>You are logged in as: <strong><?php echo getUserFullName(); ?></strong></p>
                                <p>Your role is: <strong><?php echo ucfirst(getUserRole()); ?></strong></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                            <a href="<?php echo isLoggedIn() ? 'index.php' : 'login.php'; ?>" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i> 
                                <?php echo isLoggedIn() ? 'Back to Dashboard' : 'Go to Login'; ?>
                            </a>
                            
                            <?php if (isLoggedIn()): ?>
                                <a href="logout.php" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted">If you believe this is an error, please contact your system administrator.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>