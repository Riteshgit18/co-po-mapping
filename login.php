<?php
/**
 * Login Page
 * 
 * Handles user authentication for Admin, HOD, and Teacher roles.
 */

// Include necessary files
include_once 'includes/db.php';
include_once 'includes/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirectByRole();
}

// Initialize variables
$error = '';
$username = '';

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = sanitize_input($_POST['username'], $conn);
    $password = $_POST['password']; // Don't sanitize password
    
    // Validate inputs
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // Query database for user
        $sql = "SELECT * FROM users WHERE username = '$username' AND is_active = 1 LIMIT 1";
        $result = executeQuery($conn, $sql);
        
        if ($result && getRowCount($result) === 1) {
            $user = fetchSingleRow($result);
            
            // Verify password (using password_verify for hashed passwords)
            // For demo, we'll check plain text or hashed
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                // Password is correct
                setUserSession($user);
                
                // Redirect based on role
                redirectByRole();
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

// Include header
include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="login-card">
                <h3 class="text-center mb-4">
                    <i class="fas fa-sign-in-alt text-primary me-2"></i> User Login
                </h3>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="fas fa-user me-2"></i> Username
                        </label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo htmlspecialchars($username); ?>" 
                               placeholder="Enter your username" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2"></i> Password
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Enter your password" required>
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="togglePasswordVisibility('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                    </div>
                    
                    <div class="text-center mb-3">
                        <a href="#" class="text-decoration-none">Forgot Password?</a>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <p class="mb-2">Login as different role:</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="?demo=admin" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-user-tie me-1"></i> Admin
                            </a>
                            <a href="?demo=hod" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-user-graduate me-1"></i> HOD
                            </a>
                            <a href="?demo=teacher" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-chalkboard-teacher me-1"></i> Teacher
                            </a>
                        </div>
                    </div>
                </form>
                
                <!-- Demo credentials info -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i> Demo Credentials:</h6>
                    <ul class="small mb-0">
                        <li><strong>Admin:</strong> admin / admin123</li>
                        <li><strong>HOD:</strong> hod_cse / hod123</li>
                        <li><strong>Teacher:</strong> teacher1 / teacher123</li>
                    </ul>
                    <p class="small text-muted mt-2 mb-0">Note: These are sample credentials. Please create actual users in the admin panel.</p>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p>Don't have an account? <a href="index.php#contact" class="text-decoration-none">Contact administrator</a></p>
                <p><a href="index.php" class="text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Back to Homepage</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Function to toggle password visibility
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.parentNode.querySelector('button i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Auto-fill demo credentials
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const demo = urlParams.get('demo');
    
    const demoCredentials = {
        'admin': {username: 'admin', password: 'admin123'},
        'hod': {username: 'hod_cse', password: 'hod123'},
        'teacher': {username: 'teacher1', password: 'teacher123'}
    };
    
    if (demo && demoCredentials[demo]) {
        document.getElementById('username').value = demoCredentials[demo].username;
        document.getElementById('password').value = demoCredentials[demo].password;
    }
});
</script>

<?php
// Include footer
include_once 'includes/footer.php';
?>