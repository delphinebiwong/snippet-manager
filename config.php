<?php
// ── Database Configuration ────────────────────────────────────
// Reads from environment variables (set in Apache VirtualHost on EC2).
// Falls back to localhost defaults for local development.

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'snippet_manager';

$db_error = null;
$conn     = null;

// PHP 8.1+ throws exceptions from mysqli by default.
// Disable it temporarily so we can handle the error gracefully.
mysqli_report(MYSQLI_REPORT_OFF);

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_errno) {
        $db_error = $conn->connect_error;
        $conn     = null;
    } else {
        $conn->set_charset("utf8mb4");
    }
} catch (Exception $e) {
    $db_error = $e->getMessage();
    $conn     = null;
}

session_start();
?>