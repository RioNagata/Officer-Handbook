<?php
require_once "config.php";
session_start();

$user_id = $_SESSION['user_id'] ?? 1; // fallback
$message = trim($_POST['message'] ?? '');
$recipient_id = !empty($_POST['recipient_id']) ? (int)$_POST['recipient_id'] : null;
$is_public = isset($_POST['is_public']) ? (int)$_POST['is_public'] : 1;

if ($message !== '') {
    $stmt = $mysqli->prepare("
        INSERT INTO messages (user_id, recipient_id, message, is_public, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iisi", $user_id, $recipient_id, $message, $is_public);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
        exit;
    }
    echo json_encode(["success" => true]);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Empty message"]);
}
