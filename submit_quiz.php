<?php
require_once "config.php";

$userId = $_SESSION['user_id'] ?? null;
$quizId = (int) $_POST['quiz_id'];
$score = 0;

foreach ($_POST as $key => $value) {
    if (strpos($key, 'question_') === 0) {
        $answerId = (int)$value;
        $check = $mysqli->query("SELECT is_correct FROM answers WHERE id = $answerId")->fetch_assoc();
        if ($check && $check['is_correct']) {
            $score++;
        }
    }
}

$mysqli->query("INSERT INTO quiz_results (quiz_id, score) VALUES ($quizId, $score)");
$completionId = $mysqli->insert_id;

header("Location: completion.php?id=$completionId");
exit;
