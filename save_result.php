<?php
session_start();
require_once "config.php";

header("Content-Type: application/json");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$userId = intval($_SESSION['user_id']);
$quizId = isset($_POST['quiz_id']) ? intval($_POST['quiz_id']) : 0;
$score  = isset($_POST['score']) ? intval($_POST['score']) : 0;

if ($quizId <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid quiz ID"]);
    exit;
}

// Insert result (fixed column name!)
$stmt = $mysqli->prepare("
    INSERT INTO quiz_results (user_id, quiz_id, score, completed_at) 
    VALUES (?, ?, ?, NOW())
");
$stmt->bind_param("iii", $userId, $quizId, $score);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Result saved"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}
$stmt->close();
?>
