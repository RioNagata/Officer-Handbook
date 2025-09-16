<?php
require_once "config.php";

$quizId = 1;
$quiz = $mysqli->query("SELECT * FROM quizzes WHERE id = $quizId")->fetch_assoc();
$questions = $mysqli->query("
    SELECT q.id AS q_id, q.question_text, a.id AS a_id, a.answer_text, a.is_correct
    FROM questions q
    JOIN answers a ON q.id = a.question_id
    WHERE q.quiz_id = $quizId
    ORDER BY q.id
");

$structured = [];
foreach ($questions as $row) {
    $q_id = $row['q_id'];
    if (!isset($structured[$q_id])) {
        $structured[$q_id] = [
            'question_text' => htmlspecialchars($row['question_text']), // Apply htmlspecialchars here too for questions
            'answers' => []
        ];
    }
    $structured[$q_id]['answers'][] = [
        'id' => $row['a_id'],
        'text' => htmlspecialchars($row['answer_text']), // Apply htmlspecialchars here
        'is_correct' => $row['is_correct']
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($quiz['title']) ?> - Interactive Quiz</title> <link rel="stylesheet" href="quiz.css">
    <style>
        .answer-option {
            cursor: pointer;
            user-select: none;
        }
        .answer-option.correct { background-color: #d4edda; border-color: #28a745; }
        .answer-option.wrong { background-color: #f8d7da; border-color: #dc3545; }
        .feedback { font-weight: bold; margin-top: 10px; }
        .hide { display: none; }
    </style>
</head>
<body>

<div class="container">
    <h2><?= htmlspecialchars($quiz['title']) ?></h2>
    <div id="quiz-box"></div>
    <div id="result" class="hide">
        <h3>Quiz Completed!</h3>
        <p id="score-text"></p>
    </div>
</div>

<script>
    const quizData = <?= json_encode(array_values($structured)) ?>;
    let current = 0;
    let score = 0;

    const quizBox = document.getElementById("quiz-box");

    function showQuestion() {
        if (current >= quizData.length) {
            quizBox.classList.add("hide");

            const resultEl = document.getElementById("result");
            resultEl.classList.remove("hide");
            resultEl.classList.add("show");

            document.getElementById("score-text").innerText = `You scored ${score} out of ${quizData.length}.`;
            return;
        }

        const question = quizData[current];
        let html = `<div class="question-block">`;
        html += `<p class="question-text">${question.question_text}</p>`;

        question.answers.forEach((ans, index) => {
            // The `ans.text` here is already HTML-escaped because it was done in PHP
            html += `
                <div class="answer-option" onclick="checkAnswer(${ans.is_correct}, this)">
                    ${ans.text}
                </div>`;
        });

        html += `<div class="feedback" id="feedback"></div>`;
        html += `</div>`;

        quizBox.innerHTML = html;
    }


    function checkAnswer(isCorrect, element) {
        const options = document.querySelectorAll('.answer-option');
        options.forEach(opt => opt.style.pointerEvents = 'none'); // disable further clicks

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

    showQuestion();
</script>

</body>
</html>