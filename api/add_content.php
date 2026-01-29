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

// Get JSON input first
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(["error" => "Invalid JSON input"]);
    exit;
}

// Check for token in request body (workaround for hosts that strip Authorization header)
$token = $data["_token"] ?? null;

// If not in body, try to get from headers
if (!$token) {
    // Try multiple methods to get headers
    $headers = [];
    
    if (function_exists('getallheaders')) {
        $headers = getallheaders();
    } else {
        foreach ($_SERVER as $key => $value) {
            if (substr($key, 0, 5) == 'HTTP_') {
                $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                $headers[$header] = $value;
            }
        }
    }
    
    // Convert to lowercase keys
    $headersLower = [];
    foreach ($headers as $key => $value) {
        $headersLower[strtolower($key)] = $value;
    }
    
    $authHeader = $headersLower["authorization"] ?? $headersLower["x-auth-token"] ?? null;
    
    if ($authHeader) {
        $token = str_replace("Bearer ", "", $authHeader);
    }
}

if (!$token) {
    echo json_encode(["error" => "Unauthorized - No token provided"]);
    exit;
}

// Decode and validate token
$decoded = base64_decode($token);

if (!$decoded) {
    echo json_encode(["error" => "Invalid token"]);
    exit;
}

// Get content data
$title = trim($data["title"] ?? "");
$description = trim($data["description"] ?? "");
$file_path = trim($data["file_path"] ?? "");

if (!$title || !$file_path) {
    echo json_encode(["error" => "Title and file path are required"]);
    exit;
}

// Insert into database
try {
    $stmt = $pdo->prepare("INSERT INTO contents (title, description, file_path) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $file_path]);
    
    echo json_encode([
        "message" => "Content added successfully",
        "id" => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
}
exit;