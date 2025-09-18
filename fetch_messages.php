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

echo json_encode($messages);
?>
