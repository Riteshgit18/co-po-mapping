<?php
/**
 * Database Connection File
 * 
 * This file establishes a connection to the MySQL database.
 * Include this file in any PHP script that needs database access.
 */

// Include configuration
require_once __DIR__ . '/../config/db_config.php';

// Establish database connection
$conn = getDBConnection();

// Set charset
setCharset($conn);

// Function to sanitize input
function sanitize_input($data, $conn) {
    if ($data === null) {
        return null;
    }
    return mysqli_real_escape_string($conn, trim($data));
}

// Function to execute query and return result
function executeQuery($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        // Log error (in a real project, use proper logging)
        error_log("Query failed: " . mysqli_error($conn) . " SQL: " . $sql);
        return false;
    }
    return $result;
}

// Function to fetch single row
function fetchSingleRow($result) {
    return mysqli_fetch_assoc($result);
}

// Function to fetch all rows
function fetchAllRows($result) {
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Function to get row count
function getRowCount($result) {
    return mysqli_num_rows($result);
}

// Function to get last insert ID
function getLastInsertId($conn) {
    return mysqli_insert_id($conn);
}

// Function to close connection (optional, as PHP closes automatically)
function closeConnection($conn) {
    mysqli_close($conn);
}

?>