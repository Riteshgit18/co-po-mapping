<?php
/**
 * Session Management File
 * 
 * Handles user authentication, session initialization, and role-based access control.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user's role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Get current user's ID
function getUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

// Get current user's full name
function getUserFullName() {
    return isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'User';
}

// Check if user has specific role
function hasRole($role) {
    return getUserRole() === $role;
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: ../login.php');
        exit();
    }
}

// Redirect based on role after login
function redirectByRole() {
    if (isLoggedIn()) {
        $role = getUserRole();
        switch ($role) {
            case 'admin':
                header('Location: admin/dashboard.php');
                break;
            case 'hod':
                header('Location: hod/dashboard.php');
                break;
            case 'teacher':
                header('Location: teacher/dashboard.php');
                break;
            default:
                header('Location: index.php');
        }
        exit();
    }
}

// Restrict access to specific roles
function restrictToRoles($allowedRoles) {
    requireLogin();
    
    if (!in_array(getUserRole(), $allowedRoles)) {
        // User doesn't have required role
        header('Location: ../unauthorized.php');
        exit();
    }
}

// Logout function
function logout() {
    // Clear all session variables
    $_SESSION = array();
    
    // Destroy the session
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    
    // Redirect to login page
    header('Location: ../login.php');
    exit();
}

// Set session variables after successful login
function setUserSession($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['department'] = $user['department'];
    $_SESSION['course_id'] = $user['course_id'];
    $_SESSION['login_time'] = time();
}

// Check session timeout (30 minutes)
function checkSessionTimeout() {
    $timeout = 1800; // 30 minutes in seconds
    
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $timeout)) {
        // Session expired
        logout();
    } else {
        // Update last activity time
        $_SESSION['login_time'] = time();
    }
}

// Initialize session timeout check
if (isLoggedIn()) {
    checkSessionTimeout();
}

?>