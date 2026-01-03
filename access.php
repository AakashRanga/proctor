<?php
session_start();

require __DIR__ . '/../../vendor/autoload.php';
use Firebase\JWT\JWT;

// if (!isset($_SESSION['examineeSession']['exmne_id'])) {
//     header("Location: ../index.php");
//     exit;
// }

$studentId = 1;

$apiKey    = "devkey";
$apiSecret = "sk_12345678901234567890123456789012";  // 32+ chars

$room = "student_" . $studentId;

$payload = [
    "iss" => $apiKey,
    "sub" => $studentId,
    "exp" => time() + 7200,
    "video" => [
        "roomJoin" => true,
        "room" => $room
    ]
];

$LIVEKIT_TOKEN = JWT::encode($payload, $apiSecret, "HS256");
$LIVEKIT_ROOM  = $room;
?>
