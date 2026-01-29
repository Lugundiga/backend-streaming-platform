<?php
session_start();
header("Content-Type: application/json");
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["error" => "Invalid JSON input"]);
    exit;
}

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user["password"])) {
    echo json_encode(["error" => "Invalid credentials"]);
    exit;
}

$_SESSION["user_id"] = $user["id"];
$_SESSION["role"] = $user["role"];

echo json_encode([
    "message" => "Login successful",
    "role" => $user["role"]
]);
exit;
