<?php
require_once "config.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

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

// 4. Calculate total and average for ranking
$totals = [];
foreach ($users as $userId => $username) {
    $userTotal = 0;
    $attemptedCount = 0;
    foreach ($quizzes as $quizId => $quizTitle) {
        if (isset($results[$userId][$quizId])) {
            $userTotal += $results[$userId][$quizId]['score'];
            $attemptedCount++;
        }
    }
    $totals[$userId] = [
        'total_score' => $userTotal,
        'average_score' => $attemptedCount ? round($userTotal / count($quizzes), 2) : 0
    ];
}

// 5. Sort users by total_score descending for ranking
uasort($totals, function($a, $b) {
    return $b['total_score'] <=> $a['total_score'];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Quiz Summary</title>
    <link rel="stylesheet" href="quiz.css">
    <style>
        .container { max-width: 1400px; margin: 40px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e0e0e0; padding: 10px; text-align: center; }
        th { background: #f2f2f2; color: #333; }
        td.unattempted { color: #999; font-style: italic; }
        .score { font-weight: bold; color: #1890ff; }
        .date { display: block; font-size: 12px; color: #555; margin-top: 4px; }
        h2 { color: #1890ff; margin-bottom: 20px; }

        /* Leaderboard colors */
        .gold { background-color: #ffd700; color: #000; }
        .silver { background-color: #c0c0c0; color: #000; }
        .bronze { background-color: #cd7f32; color: #fff; }
    </style>
</head>
<body>
<?php include('navigation.php'); ?>
<div class="container">
    <h2>User Quiz Summary</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>User</th>
                <?php foreach ($quizzes as $quizTitle): ?>
                    <th><?= htmlspecialchars($quizTitle) ?></th>
                <?php endforeach; ?>
                <th>Total Score</th>
                <th>Average Score</th>
            </tr>
        </thead>
        <tbody>
            <?php $rank = 1; ?>
            <?php foreach ($totals as $userId => $userTotals): ?>
                <?php
                    // Apply leaderboard colors for top 3
                    $class = '';
                    if ($rank === 1) $class = 'gold';
                    elseif ($rank === 2) $class = 'silver';
                    elseif ($rank === 3) $class = 'bronze';
                ?>
                <tr class="<?= $class ?>">
                    <td><?= $rank++ ?></td>
                    <td><?= htmlspecialchars($users[$userId]) ?></td>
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
                    <td class="score"><?= htmlspecialchars($userTotals['total_score']) ?>%</td>
                    <td class="score"><?= htmlspecialchars($userTotals['average_score']) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include('footer.php'); ?>
</body>
</html>
