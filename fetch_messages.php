<?php
session_start();
require 'config.php';

$result = $mysqli->query("
    SELECT m.id, m.message, m.created_at, u.username
    FROM chat_messages m
    JOIN users u ON u.id = m.user_id
    ORDER BY m.created_at ASC
");

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

$other_user_id = isset($_GET['recipient_id']) ? (int)$_GET['recipient_id'] : 0;
$stmt = $mysqli->prepare("
    SELECT user_id, message, DATE_FORMAT(created_at, '%H:%i') AS time 
    FROM chat_messages 
    WHERE (user_id = ? AND recipient_id = ?) OR (user_id = ? AND recipient_id = ?)
    ORDER BY created_at ASC
");
$stmt->bind_param("iiii", $sender_id, $other_user_id, $other_user_id, $sender_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);

?>
