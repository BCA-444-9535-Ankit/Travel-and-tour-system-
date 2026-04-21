<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ==============================
   Database Configuration
============================== */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tour_travels');

/* ==============================
   Create Connection
============================== */
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS,DB_NAME);

/* ==============================
   Check Connection
============================== */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ==============================
   Set Charset
============================== */
$conn->set_charset("utf8mb4");

/* ==============================
   Error Reporting (Dev Mode)
============================== */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ==============================
   Helper Function
============================== */
function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}
?>