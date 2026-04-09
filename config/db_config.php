<?php
/**
 * Database Configuration File
 * 
 * This file contains database connection settings.
 * Modify these values according to your local XAMPP setup.
 */

// Database connection constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'co_po_mapping');

// Create connection
function getDBConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    return $conn;
}

// Set charset to UTF-8
function setCharset($conn) {
    mysqli_set_charset($conn, "utf8");
}

?>