<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if host is logged in
if (!isset($_SESSION['host_id'])) {
    // Not logged in → redirect to login page
    header("Location: ../auth/login.php");
    exit;
}
?>
