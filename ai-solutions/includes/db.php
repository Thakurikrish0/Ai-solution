<?php
// ============================================================
// includes/db.php
// Database connection file - connects to MySQL via XAMPP
// ============================================================

// Database configuration
define('DB_HOST', 'localhost');       // XAMPP default host
define('DB_USER', 'root');            // XAMPP default username
define('DB_PASS', '');                // XAMPP default password (empty)
define('DB_NAME', 'ai_solutions_db'); // Our database name

// Create connection using mysqli
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check if connection was successful
if ($conn->connect_error) {
    // Stop the page and show error message
    die("Connection failed: " . $conn->connect_error);
}

// Set character encoding to UTF-8 for proper text handling
$conn->set_charset("utf8");
?>
