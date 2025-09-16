<?php
// quiz_complete.php

// Use existing database connection
require_once "config.php";

// --- Get user ID (in real app this comes from session/login) ---
$userId = 1; // Example: $_SESSION['user_id'];

// --- Fetch best score for each quiz ---
$sql = "
    SELECT q.id AS quiz_id, q.title AS quiz_title, u.username,
           MAX(qr.score) AS best_score,
           SUBSTRING_INDEX(
               GROUP_CONCAT(qr.completed_at ORDER BY qr.score DESC, qr.completed_at DESC),
               ',', 1
           ) AS achieved_at
    FROM quizzes q
    JOIN quiz_results qr ON q.id = qr.quiz_id
    JOIN users u ON qr.user_id = u.id
    WHERE qr.user_id = ?
    GROUP BY q.id, q.title, u.username
    ORDER BY q.id
";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$results = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Quiz Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: #28a745;
            margin-bottom: 30px;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .score {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <?php include('navigation.php'); ?>
    <h1>🏆 Your Best Quiz Results</h1>
    <?php if ($results->num_rows > 0): ?>
        <table>
            <tr>
                <th>Quiz</th>
                <th>Best Score</th>
                <th>Date Achieved</th>
            </tr>
            <?php while ($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['quiz_title']) ?></td>
                    <td class="score"><?= $row['best_score'] ?></td>
                    <td><?= date("F j, Y, g:i a", strtotime($row['achieved_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No quiz results found.</p>
    <?php endif; ?>
</body>
</html>
