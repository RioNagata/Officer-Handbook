<?php
require_once "config.php";

// 1. Fetch all quizzes
$quizResult = $mysqli->query("SELECT id, title FROM quizzes ORDER BY id");
$quizzes = [];
while ($q = $quizResult->fetch_assoc()) {
    $quizzes[$q['id']] = $q['title'];
}

// 2. Fetch all users
$userResult = $mysqli->query("SELECT id, username FROM users ORDER BY username");
$users = [];
while ($u = $userResult->fetch_assoc()) {
    $users[$u['id']] = $u['username'];
}

// 3. Fetch all quiz results (best score + last attempt)
$result = $mysqli->query("
    SELECT user_id, quiz_id, MAX(score) as best_score, MAX(completed_at) as last_attempt
    FROM quiz_results
    GROUP BY user_id, quiz_id
");

// Organize results by user and quiz
$results = [];
while ($row = $result->fetch_assoc()) {
    $results[$row['user_id']][$row['quiz_id']] = [
        'score' => $row['best_score'],
        'last_attempt' => $row['last_attempt']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Quiz Summary</title>
    <link rel="stylesheet" href="quiz.css">
    <style>
        .container { max-width: 1200px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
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
    <h2>User Quiz Summary</h2>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <?php foreach ($quizzes as $quizTitle): ?>
                    <th><?= htmlspecialchars($quizTitle) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $userId => $username): ?>
                <tr>
                    <td><?= htmlspecialchars($username) ?></td>
                    <?php foreach ($quizzes as $quizId => $quizTitle): ?>
                        <?php if (isset($results[$userId][$quizId])): 
                            $score = $results[$userId][$quizId]['score'];
                            $date = date('Y-m-d', strtotime($results[$userId][$quizId]['last_attempt']));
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
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
