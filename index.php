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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Officer Essentials Hub</title>
  <link rel="stylesheet" href="homecss.css">
</head>
<body>
  <?php include('navigation.php');?>

  <div class="grid">
    <div class="card">
      <h2>Toggl</h2>
      <p>Learn about our mission, values, history, and organizational structure.</p>
      <a href="toggl.php">Read More</a>
    </div>

    <div class="card">
      <h2>Hour Usage</h2>
      <p>Understand your responsibilities and those of your peers. Role descriptions and expectations are outlined here.</p>
      <a href="hour-usage.php">Read More</a>
    </div>

    <div class="card">
      <h2>Policies & Conduct</h2>
      <p>Review our code of conduct, ethical guidelines, phone uses, dress code, and more.</p>
      <a href="policy.php">Read More</a>
    </div>

    <div class="card">
      <h2>Systems & Tools</h2>
      <p>Instructions and access links for key platforms and software you’ll use.</p>
      <a href="systems.php">Read More</a>
    </div>

    <div class="card">
      <h2>Communication Protocols</h2>
      <p>Learn how we communicate internally, report issues, and document progress.</p>
      <a href="communication.php">Read More</a>
    </div>
  </div>

   <?php include('footer.php');?>
</body>
</html>
