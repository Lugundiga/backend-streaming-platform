<?php
header("Content-Type: application/json");
require "../config/db.php";

$stmt = $pdo->query("SELECT id, title, description FROM contents");
$content = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($content);
