<?php
header("Content-Type: application/json");

// Database configuration
$host = "sql104.infinityfree.com";
$db   = "if0_40887063_streaming_platform";
$user = "if0_40887063";
$pass = "Ibrahim913";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=UTF8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Get JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(["error" => "Invalid JSON input"]);
    exit;
}

// Check for token in request body first
$token = $data["_token"] ?? null;

// If not in body, try headers
if (!$token) {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $headersLower = array_change_key_case($headers, CASE_LOWER);
    $authHeader = $headersLower["authorization"] ?? $headersLower["x-auth-token"] ?? null;
    
    if ($authHeader) {
        $token = str_replace("Bearer ", "", $authHeader);
    }
}

if (!$token) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$id = $data["id"] ?? 0;
$title = trim($data["title"] ?? "");
$description = trim($data["description"] ?? "");
$file_path = trim($data["file_path"] ?? "");

if (!$id || !$title) {
    echo json_encode(["error" => "ID and title are required"]);
    exit;
}

// Build update query
$updates = ["title = ?"];
$params = [$title];

if ($description !== "") {
    $updates[] = "description = ?";
    $params[] = $description;
}

if ($file_path !== "") {
    $updates[] = "file_path = ?";
    $params[] = $file_path;
}

$params[] = $id;

try {
    $sql = "UPDATE contents SET " . implode(", ", $updates) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Content updated successfully"]);
    } else {
        echo json_encode(["error" => "Content not found or no changes made"]);
    }
} catch (PDOException $e) {
    echo json_encode(["error" => "Database error"]);
}
exit;