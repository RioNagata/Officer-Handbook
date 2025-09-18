<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

if (isset($_POST['message']) && !empty(trim($_POST['message']))) {
    $user_id = $_SESSION['user_id'];
    $message = trim($_POST['message']);

    $stmt = $mysqli->prepare("INSERT INTO chat_messages (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $message);
    $stmt->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Empty message']);
}
?>
