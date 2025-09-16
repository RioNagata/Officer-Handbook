<?php
require_once "config.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'] ?? null;
    $quizId = (int) $_POST['quiz_id'];
    $score = (int) $_POST['score'];

    if ($userId && $quizId && $score >= 0) {

        // This SQL INSERTS a new row or UPDATES it if one exists
        $sql = "
            INSERT INTO quiz_results (user_id, quiz_id, score)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
                score = IF(VALUES(score) > score, VALUES(score), score),
                completed_at = IF(VALUES(score) > score, CURRENT_TIMESTAMP, completed_at)
        ";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("iii", $userId, $quizId, $score);

        if ($stmt->execute()) {
            // Get the row that was just inserted or updated
            $result = $mysqli->query("
                SELECT id FROM quiz_results WHERE user_id = $userId AND quiz_id = $quizId
            ")->fetch_assoc();

            echo json_encode(['success' => true, 'id' => $result['id']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Query failed: ' . $stmt->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing or invalid input']);
    }
}
