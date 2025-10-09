<?php
require_once "config.php";
session_start();

$user_id = $_SESSION['user_id'] ?? 1;
$message = trim($_POST['message'] ?? '');
$is_public = isset($_POST['is_public']) ? (int)$_POST['is_public'] : 1;
$recipient_id = isset($_POST['recipient_id']) && $_POST['recipient_id'] !== '' 
    ? (int)$_POST['recipient_id'] 
    : null;

if ($message === '') {
    http_response_code(400);
    echo json_encode(["error" => "Empty message"]);
    exit;
}

if ($is_public) {
    // Public chat (recipient_id must be NULL)
    $stmt = $mysqli->prepare("
        INSERT INTO messages (user_id, recipient_id, message, is_public, created_at)
        VALUES (?, NULL, ?, 1, NOW())
    ");
    $stmt->bind_param("is", $user_id, $message);
} else {
    // Direct message (recipient_id required)
    if (!$recipient_id) {
        http_response_code(400);
        echo json_encode(["error" => "Missing recipient for DM"]);
        exit;
    }
    $stmt = $mysqli->prepare("
        INSERT INTO messages (user_id, recipient_id, message, is_public, created_at)
        VALUES (?, ?, ?, 0, NOW())
    ");
    $stmt->bind_param("iis", $user_id, $recipient_id, $message);
}

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["error" => $stmt->error]);
    exit;
}

echo json_encode(["success" => true]);
