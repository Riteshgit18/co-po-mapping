<?php
/**
 * Logout Script
 * 
 * Handles user logout and session destruction.
 */

// Include session management
include_once 'includes/session.php';

// Perform logout
logout();

// Note: The logout() function already redirects to login.php
// This is just a fallback
header('Location: login.php');
exit();
?>