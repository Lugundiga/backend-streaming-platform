<?php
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
