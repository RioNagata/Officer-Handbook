<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Officer Essentials Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1 class="webtitle">Officer Handbook Hub</h1>
    <p>Everything you need to know to operate confidently within our organization.</p>
  </header>
  <nav>
  <ul class="main-nav">
    <li><a href="index.php">Home</a></li>
    <li><a href="user_progress.php">Quiz Completion</a></li>
    
    <li class="has-submenu">
        <a href="systems.php">Knowledge</a>
        
        <ul class="submenu">
            <li><a href="hour-usage.php">Hour Usage</a></li>
            <li><a href="systems.php">Systems</a></li>
            <li><a href="communication.php">Communication</a></li>
            <li><a href="policy.php">Policy</a></li>
            <li><a href="slack.php">Slack</a></li>
        </ul>
    </li>

    <li><a href="faq.php">FAQ</a></li>
    <li><a href="user_progress.php">Leaderboard</a></li>
    <li><a href="personal_result.php">Personal Result</a></li>    
    <li><a href="logout.php">Log Out</a></li>
  </ul>
</nav>
<script>
  // Add hamburger toggle
  const toggle = document.createElement('div');
  toggle.classList.add('menu-toggle');
  toggle.textContent = '☰ Menu';
  document.querySelector('nav').prepend(toggle);

  const mainNav = document.querySelector('.main-nav');

  toggle.addEventListener('click', () => {
    mainNav.classList.toggle('show');
  });

  // Enable submenu tap toggle on mobile
  document.querySelectorAll('.has-submenu > a').forEach(link => {
    link.addEventListener('click', e => {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        link.parentElement.classList.toggle('open');
      }
    });
  });
</script>

</body>
</html> 
