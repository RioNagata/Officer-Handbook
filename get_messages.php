<?php
require_once "config.php";
session_start();

$currentUserId = $_SESSION['user_id'] ?? 0;
$mode = $_GET['mode'] ?? 'public';
$recipient_id = isset($_GET['recipient_id']) ? (int)$_GET['recipient_id'] : null;

if ($mode === "public") {
    $sql = "
        SELECT m.id,
               m.user_id AS sender_id,
               m.recipient_id,
               u.username,
               m.message,
               DATE_FORMAT(m.created_at, '%H:%i') AS time
        FROM messages m
        JOIN users u ON u.id = m.user_id
        WHERE m.is_public = 1
        ORDER BY m.created_at ASC
    ";
    $stmt = $mysqli->prepare($sql);
} else {
    $sql = "
        SELECT m.id,
               m.user_id AS sender_id,
               m.recipient_id,
               u.username,
               m.message,
               DATE_FORMAT(m.created_at, '%H:%i') AS time
        FROM messages m
        JOIN users u ON u.id = m.user_id
        WHERE m.is_public = 0
          AND (
            (m.user_id = ? AND m.recipient_id = ?)
            OR (m.user_id = ? AND m.recipient_id = ?)
          )
        ORDER BY m.created_at ASC
    ";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("iiii", $currentUserId, $recipient_id, $recipient_id, $currentUserId);
}

$stmt->execute();
$result = $stmt->get_result();

header("Content-Type: application/json");
echo json_encode($result->fetch_all(MYSQLI_ASSOC));
