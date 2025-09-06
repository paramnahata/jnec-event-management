<?php
// --- Database Configuration ---
// Update these credentials as per your local setup
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // XAMPP default is empty
$db_name = "jnec_events";

$mysqli = @new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_errno) {
    // Friendly message for demo; in production, log instead of echoing
    die("Database connection failed: " . $mysqli->connect_error);
}

// Optional: set charset
$mysqli->set_charset("utf8mb4");
?>
