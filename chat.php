<?php
session_start();
require_once "config.php";

$userId = $_SESSION['user_id'] ?? 0;
$action = $_GET['action'] ?? '';

if (!$userId) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

if ($action === 'send' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $mysqli->prepare("INSERT INTO chat_messages (user_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $msg);
        $stmt->execute();
        echo json_encode(['status' => 'success']);
        exit;
    }
}

if ($action === 'fetch') {
    $lastId = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;
    $stmt = $mysqli->prepare("SELECT c.id, c.message, c.created_at, u.username 
                              FROM chat_messages c 
                              JOIN users u ON u.id = c.user_id 
                              WHERE c.id > ? ORDER BY c.id ASC");
    $stmt->bind_param("i", $lastId);
    $stmt->execute();
    $res = $stmt->get_result();
    $messages = [];
    while ($row = $res->fetch_assoc()) {
        $messages[] = $row;
    }
    echo json_encode($messages);
    exit;
}
?>
