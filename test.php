<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Quiz</title>
  <style>
    body {
      margin: 0;
      background: #f8fafc;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .quiz-box {
      background: white;
      padding: 30px;
      max-width: 500px;
      width: 90%;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .quiz-box h2 {
      margin-bottom: 20px;
      font-size: 22px;
      color: #1f2937;
    }

    .options {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .option {
      padding: 12px 18px;
      border-radius: 8px;
      border: 2px solid #d1d5db;
      background-color: #f1f5f9;
      color: #1f2937;
      cursor: pointer;
      transition: 0.3s;
    }

    .option:hover {
      background-color: #e2e8f0;
    }

    .option.correct {
      background-color: #d1fae5;
      border-color: #10b981;
      color: #065f46;
    }

    .option.incorrect {
      background-color: #fee2e2;
      border-color: #ef4444;
      color: #991b1b;
    }

    .option.disabled {
      pointer-events: none;
      opacity: 0.7;
    }

    .feedback {
      margin-top: 20px;
      font-weight: 600;
      font-size: 16px;
    }

    .feedback.correct {
      color: #059669;
    }

    .feedback.incorrect {
      color: #b91c1c;
    }
  </style>
</head>
<body>

  <div class="quiz-box">
    <h2 id="question">What does HTML stand for?</h2>
    <div class="options">
      <div class="option" onclick="checkAnswer(this, true)">HyperText Markup Language</div>
      <div class="option" onclick="checkAnswer(this, false)">Hyper Trainer Marking Language</div>
      <div class="option" onclick="checkAnswer(this, false)">HighText Machine Language</div>
      <div class="option" onclick="checkAnswer(this, false)">None of the above</div>
    </div>
    <div class="feedback" id="feedback"></div>
  </div>

  <script>
    function checkAnswer(el, isCorrect) {
      const options = document.querySelectorAll('.option');
      const feedback = document.getElementById('feedback');

      options.forEach(option => {
        option.classList.add('disabled');
      });

      if (isCorrect) {
        el.classList.add('correct');
        feedback.textContent = '✅ Correct answer!';
        feedback.classList.add('correct');
      } else {
        el.classList.add('incorrect');
        feedback.textContent = '❌ Wrong answer. Try again next time!';
        feedback.classList.add('incorrect');
      }
    }
  </script>

</body>
</html>
