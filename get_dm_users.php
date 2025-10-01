<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$loggedInId = $_SESSION['user_id'];

$stmt = $mysqli->prepare("SELECT id, username FROM users WHERE id != ?");
$stmt->bind_param("i", $loggedInId);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
