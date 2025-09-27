<?php
// Enhanced database connection with security and error handling
require_once 'includes/security.php';

// Database configuration
$servername = "127.0.0.1";
$username = "root"; // XAMPP default username
$password = ""; // XAMPP default password (empty)
$dbname = "happypulse_db";

// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Create connection with charset specification
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Set charset to UTF-8 for proper character handling
    $conn->set_charset("utf8mb4");
    
    // Check connection
    if ($conn->connect_error) {
        logSecurityEvent('DB_CONNECTION_FAILED', 'Connection failed: ' . $conn->connect_error);
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Set SQL mode for better data integrity
    $conn->query("SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'");
    
} catch (Exception $e) {
    // Log the error
    error_log("Database Error: " . $e->getMessage());
    
    // Show user-friendly error in production
    if (!defined('DEVELOPMENT_MODE')) {
        die("Üzgünüz, şu anda bir teknik sorun yaşıyoruz. Lütfen daha sonra tekrar deneyin.");
    } else {
        die("Database Error: " . $e->getMessage());
    }
}

// Database helper functions
function sanitizeForDB($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('sanitizeForDB', $data);
    }
    return $conn->real_escape_string(trim($data));
}

function executeQuery($sql, $params = [], $types = '') {
    global $conn;
    
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $result = $stmt->execute();
        if (!$result) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        return $stmt;
        
    } catch (Exception $e) {
        error_log("Query Error: " . $e->getMessage() . " SQL: " . $sql);
        throw $e;
    }
}

function beginTransaction() {
    global $conn;
    $conn->autocommit(FALSE);
}

function commitTransaction() {
    global $conn;
    $conn->commit();
    $conn->autocommit(TRUE);
}

function rollbackTransaction() {
    global $conn;
    $conn->rollback();
    $conn->autocommit(TRUE);
}

// Initialize secure session
secureSession();
?>
