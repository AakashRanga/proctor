<?php
require __DIR__ . '/../../vendor/autoload.php';


use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$apiKey = 'devkey';
$apiSecret = 'sk_12345678901234567890123456789012'; // 32+ chars required

$studentId = 101;
$roomName = "student_" . $studentId;

$now = time();

$payload = [
    "iss" => $apiKey,
    "sub" => $studentId,
    "exp" => $now + 3600,
    "video" => [
        "roomJoin" => true,
        "room" => $roomName
    ]
];

$jwt = JWT::encode($payload, $apiSecret, 'HS256');

echo json_encode([
    "token" => $jwt,
    "room" => $roomName
]);
