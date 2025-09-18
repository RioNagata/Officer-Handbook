<?php
session_start();
require_once "config.php";

// Get quizId from URL, default to 1 if not provided
$quizId = isset($_GET['id']) ? (int) $_GET['id'] : 1;

// Fetch quiz info
$quizStmt = $mysqli->prepare("SELECT * FROM quizzes WHERE id = ?");
$quizStmt->bind_param("i", $quizId);
$quizStmt->execute();
$quiz = $quizStmt->get_result()->fetch_assoc();

if (!$quiz) {
    die("Quiz not found.");
}

// Fetch questions + answers
$qStmt = $mysqli->prepare("
    SELECT q.id AS q_id, q.question_text, a.id AS a_id, a.answer_text, a.is_correct
    FROM questions q
    JOIN answers a ON q.id = a.question_id
    WHERE q.quiz_id = ?
");
$qStmt->bind_param("i", $quizId);
$qStmt->execute();
$questions = $qStmt->get_result();

$structured = [];
foreach ($questions as $row) {
    $q_id = $row['q_id'];
    if (!isset($structured[$q_id])) {
        $structured[$q_id] = [
            'question_text' => htmlspecialchars($row['question_text']),
            'answers' => []
        ];
    }
    $structured[$q_id]['answers'][] = [
        'id' => $row['a_id'],
        'text' => htmlspecialchars($row['answer_text']),
        'is_correct' => $row['is_correct']
    ];
}

// Randomize order
$quizData = array_values($structured);
shuffle($quizData);
foreach ($quizData as &$question) {
    shuffle($question['answers']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($quiz['title']) ?> - Quiz</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f9fb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { margin-bottom: 20px; color: #333; }

        .question-card { margin-bottom: 30px; }
        .question-text { font-size: 18px; margin-bottom: 10px; }
        .answer-option {
            display: block;
            background-color: #f0f0f0;
            border: 2px solid transparent;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            user-select: none;
        }
        .answer-option.correct { background-color: #d4edda; border-color: #28a745; }
        .answer-option.wrong { background-color: #f8d7da; border-color: #dc3545; }
        .answer-option:hover { background-color: #e8e8e8; }
        .feedback { font-weight: bold; margin-top: 10px; }

        #progress-text { margin-bottom: 20px; font-weight: bold; }

        /* Result styling and animation */
        .result-box {
            display: none; /* hidden initially */
            text-align: center;
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            animation: slideFadeIn 0.5s ease-out forwards;
        }
        .result-title { font-size: 28px; font-weight: bold; color: #333; }
        .result-subtitle { font-size: 20px; margin: 10px 0; color: #555; }
        .result-score { font-size: 40px; margin-top: 20px; color: #1890ff; font-weight: bold; }
        .feedback-message { margin-top: 15px; font-size: 18px; }

        @keyframes slideFadeIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .btn {
            margin: 10px;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #0056b3;
        }

    </style>
</head>
<body>
<div class="container">
    <h2><?= htmlspecialchars($quiz['title']) ?></h2>
    <div id="progress-text"></div>
    <div id="quiz-box"></div>

    <div id="result" class="result-box">
    <div class="result-title">🎉 Quiz Completed!</div>
    <div class="result-subtitle" id="score-summary"></div>
    <div class="result-score" id="score-text"></div>
    <div class="feedback-message" id="final-feedback"></div>

    <!-- Buttons -->
    <div style="margin-top: 30px;">
        <div style="margin-top: 30px;">
            <a href="quiz.php?id=<?= $quizId ?>"><button class="btn">🔄 Retake Quiz</button></a>
            <a href="index.php"><button class="btn">🏠 Home</button></a>
        </div>
    </div>
</div>

</div>


<script>
const quizData = <?= json_encode($quizData) ?>;
const quizId = <?= $quizId ?>;
let current = 0;
let score = 0;

const quizBox = document.getElementById("quiz-box");
const progressText = document.getElementById("progress-text");
const resultEl = document.getElementById("result");
const scoreSummaryEl = document.getElementById("score-summary");
const scoreTextEl = document.getElementById("score-text");
const finalFeedbackEl = document.getElementById("final-feedback");

function showQuestion() {
    if (!quizData || current >= quizData.length) {
        displayResult();
        return;
    }

    const question = quizData[current];
    progressText.innerText = `Question ${current + 1} of ${quizData.length}`;

    let html = `<div class="question-card">`;
    html += `<p class="question-text">${question.question_text}</p>`;
    question.answers.forEach(ans => {
        html += `<div class="answer-option" onclick="checkAnswer(${ans.is_correct}, this)">${ans.text}</div>`;
    });
    html += `<div class="feedback" id="feedback"></div></div>`;

    quizBox.innerHTML = html;
}

function checkAnswer(isCorrect, element) {
    document.querySelectorAll('.answer-option').forEach(opt => opt.style.pointerEvents = 'none');

    const feedback = document.getElementById("feedback");
    if (isCorrect) {
        element.classList.add("correct");
        feedback.textContent = "✅ Correct!";
        feedback.style.color = "#28a745";
        score++;
    } else {
        element.classList.add("wrong");
        feedback.textContent = "❌ Wrong!";
        feedback.style.color = "#dc3545";
    }

    setTimeout(() => {
        current++;
        showQuestion();
    }, 1200);
}

function displayResult() {
    quizBox.innerHTML = "";
    progressText.innerText = "";

    resultEl.style.display = "block"; // show container
    // Remove and re-add class to trigger animation if needed
    resultEl.classList.remove("result-box");
    void resultEl.offsetWidth; // force reflow
    resultEl.classList.add("result-box");

    const percent = quizData.length ? Math.round((score / quizData.length) * 100) : 0;
    scoreSummaryEl.innerText = `You answered ${score} out of ${quizData.length} correctly.`;
    scoreTextEl.innerText = `${percent}%`;
    finalFeedbackEl.innerText = percent >= 75 ? "Great job! ✅" : "Keep practicing! 💪";
    finalFeedbackEl.style.color = percent >= 75 ? "#28a745" : "#dc3545";

    // Save result
    fetch("save_result.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `quiz_id=${quizId}&score=${score}`
    })
    .then(r => r.json())
    .then(data => console.log("Save result:", data))
    .catch(err => console.error("Error saving result:", err));
}

// Start quiz
showQuestion();
</script>
</body>
</html>
