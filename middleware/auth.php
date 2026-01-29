<?php
$headers = getallheaders();

if (!isset($headers["Authorization"])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$token = base64_decode(str_replace("Bearer ", "", $headers["Authorization"]));
$userId = explode(":", $token)[0];

if (!$userId) {
    echo json_encode(["error" => "Invalid token"]);
    exit;
}
