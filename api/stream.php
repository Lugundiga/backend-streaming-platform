<?php
require "../config/db.php";
require "../middleware/auth.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT file_path FROM contents WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetchColumn();

if (!$file || !file_exists($file)) {
    http_response_code(404);
    exit;
}

header("Content-Type: video/mp4");
header("Content-Length: " . filesize($file));
readfile($file);
exit;
