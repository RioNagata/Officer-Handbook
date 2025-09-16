<?php
require_once "config.php";

// Fetch user quiz progress
$sql = "
    SELECT 
        u.username,
        q.title AS quiz_title,
        qr.score,
        qr.completed_at
    FROM users u
    LEFT JOIN quiz_results qr ON u.id = qr.user_id
    LEFT JOIN quizzes q ON q.id = qr.quiz_id
    ORDER BY u.username, qr.completed_at DESC
";

$result = $mysqli->query($sql);

// Organize data by user
$users = [];
while ($row = $result->fetch_assoc()) {
    $username = $row['username'];
    if (!isset($users[$username])) {
        $users[$username] = [];
    }
    $users[$username][] = [
        'quiz_title' => $row['quiz_title'],
        'score' => $row['score'],
        'completed_at' => $row['completed_at']
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Quiz Progress</title>
    <link rel="stylesheet" href="quiz.css">
    <style>
        .user-section {
            margin-bottom: 40px;
        }
        .user-section h3 {
            margin-bottom: 10px;
            color: #1890ff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .no-progress {
            color: #999;
        }
    </style>
</head>
<body>
<?php include('navigation.php'); ?>
<div class="container">
    <h2>User Quiz Progress</h2>

    <?php foreach ($users as $username => $progressList): ?>
        <div class="user-section">
            <h3>👤 <?= htmlspecialchars($username) ?></h3>

            <?php if (count($progressList) > 0 && $progressList[0]['quiz_title']): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Quiz</th>
                            <th>Score</th>
                            <th>Completed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($progressList as $progress): ?>
                            <tr>
                                <td><?= htmlspecialchars($progress['quiz_title']) ?></td>
                                <td><?= htmlspecialchars($progress['score']) ?></td>
                                <td><?= htmlspecialchars($progress['completed_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-progress">No quiz results found.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
