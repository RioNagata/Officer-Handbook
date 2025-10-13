<?php 

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Officer Handbook</title>
  <link rel="stylesheet" href="styles.css"> <!-- your CSS file -->
</head>
<body>
<?php include('navigation.php');?>
  <!-- MAIN CONTENT -->
  <main>
    <h1>Welcome to the Officer Handbook</h1>
    <p>
      This handbook is your go-to guide for understanding your role, responsibilities, 
      and the standards of our organization. Use the navigation above or the links below 
      to quickly find the information you need.
    </p>

    <h2>Table of Contents</h2>
    <ul>
      <li><a href="hour-usage.php">Hour Usage</a></li>
            <li><a href="systems.php">Systems</a></li>
            <li><a href="communication.php">Communication</a></li>
            <li><a href="policy.php">Policy</a></li>
            <li><a href="slack.php">Slack</a></li>
    </ul>

    <h2 id="resources">Featured Resources</h2>
    <p>📌 <strong>Updated:</strong> Emergency Response Protocol (Oct 2025)</p>
    <p>📌 <strong>Popular:</strong> Officer Communication Guidelines</p>

    <h2 id="faq">Frequently Asked Questions</h2>
    <div class="faq-container">
      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span> What is the purpose of this handbook?
        </div>
        <div class="faq-answer">
          It provides guidance, policies, and resources for officers to perform their duties effectively.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span> Where can I find emergency procedures?
        </div>
        <div class="faq-answer">
          Check the <a href="#emergency">Emergency Protocols</a> section for detailed steps.
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
 <?php include('footer.php');?>

  <!-- FAQ TOGGLE SCRIPT -->
  <script>
    document.querySelectorAll('.faq-item').forEach(item => {
      item.addEventListener('click', () => {
        item.classList.toggle('active');
      });
    });
  </script>

</body>
</html>
