<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view this page.");
}

$loggedInUserId = $_SESSION['user_id'];

// 1. Fetch all quizzes
$quizResult = $mysqli->query("SELECT id, title FROM quizzes ORDER BY id");
$quizzes = [];
while ($q = $quizResult->fetch_assoc()) {
    $quizzes[$q['id']] = $q['title'];
}

// 2. Fetch logged-in user info
$userResult = $mysqli->prepare("SELECT username FROM users WHERE id = ?");
$userResult->bind_param("i", $loggedInUserId);
$userResult->execute();
$userData = $userResult->get_result()->fetch_assoc();

if (!$userData) {
    die("User not found.");
}
$username = $userData['username'];

// 3. Fetch quiz results for this user (best score + last attempt)
$result = $mysqli->prepare("
    SELECT quiz_id, MAX(score) as best_score, MAX(completed_at) as last_attempt
    FROM quiz_results
    WHERE user_id = ?
    GROUP BY quiz_id
");
$result->bind_param("i", $loggedInUserId);
$result->execute();
$resData = $result->get_result();

$results = [];
while ($row = $resData->fetch_assoc()) {
    $results[$row['quiz_id']] = [
        'score' => $row['best_score'],
        'last_attempt' => $row['last_attempt']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($username) ?> - My Quiz Results</title>
    <link rel="stylesheet" href="quiz.css">
    <style>
        .container { max-width: 900px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e0e0e0; padding: 10px; text-align: center; }
        th { background: #f2f2f2; color: #333; }
        td.unattempted { color: #999; font-style: italic; }
        .score { font-weight: bold; color: #1890ff; }
        .date { display: block; font-size: 12px; color: #555; margin-top: 4px; }
        h2 { color: #1890ff; margin-bottom: 20px; }
    </style>
</head>
<body>
<?php include('navigation.php'); ?>
<div class="container">
    <h2>👤 <?= htmlspecialchars($username) ?> - My Quiz Results</h2>
    <table>
        <thead>
            <tr>
                <?php foreach ($quizzes as $quizTitle): ?>
                    <th><?= htmlspecialchars($quizTitle) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($quizzes as $quizId => $quizTitle): ?>
                    <?php if (isset($results[$quizId])): 
                        $score = $results[$quizId]['score'];
                        $date = date('Y-m-d', strtotime($results[$quizId]['last_attempt']));
                    ?>
                        <td>
                            <span class="score"><?= htmlspecialchars($score) ?>%</span>
                            <span class="date"><?= htmlspecialchars($date) ?></span>
                        </td>
                    <?php else: ?>
                        <td class="unattempted">Unattempted</td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>
</div>
<?php include('footer.php'); ?>
</body>
</html>
