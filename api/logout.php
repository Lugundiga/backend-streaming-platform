<?php
session_start();
header("Content-Type: application/json");
require "../config/db.php";

// Destroy the session
session_destroy();

// Return JSON response
echo json_encode([
    "message" => "Logged out successfully"
]);
exit;
?>