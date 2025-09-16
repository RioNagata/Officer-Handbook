<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ - Officer Handbook</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include('navigation.php');?>

  <main>
    <h1>Frequently Asked Questions</h1>
    <div class="faq-container">
      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          What is the purpose of this handbook? 
        </div>
        <div class="faq-answer">
          This handbook serves as a guide to help you understand company policies, systems, and best practices for working efficiently and professionally.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          Where can I find login details for systems and tools?
        </div>
        <div class="faq-answer">
          All login details and credentials are stored securely in the password management system. Access is restricted based on your role.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          How do I report technical issues?
        </div>
        <div class="faq-answer">
          Technical issues should be reported through the designated support channel or directly to your supervisor, depending on urgency.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          What is the correct way to log work hours?
        </div>
        <div class="faq-answer">
          Use the time tracking system (e.g., Toggl or equivalent) to log your hours. Ensure tasks are clearly named and hours are updated daily.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          Can I use company tools for personal projects?
        </div>
        <div class="faq-answer">
          No, company systems, tools, and resources must only be used for work-related purposes. Misuse may lead to disciplinary action.
        </div>
      </div>

      <!-- More questions -->
      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          How do I request time off?
        </div>
        <div class="faq-answer">
          Submit a request through the HR system at least two weeks in advance. Approval from your supervisor is required.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          What should I do if I forget my password?
        </div>
        <div class="faq-answer">
          Use the password reset option in the system or contact IT support for assistance.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          Who should I contact in case of an emergency?
        </div>
        <div class="faq-answer">
          Contact your immediate supervisor and follow the company’s emergency response protocol listed in the handbook.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          What is the dress code policy?
        </div>
        <div class="faq-answer">
          The dress code is business casual unless otherwise specified for special events or client meetings.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span class="faq-toggle">+</span>
          Can I work remotely?
        </div>
        <div class="faq-answer">
          Remote work is allowed based on role and manager approval. Ensure communication and productivity standards are maintained.
        </div>
      </div>
    </div>
  </main>

  <?php include('footer.php');?>

  <script>
    document.querySelectorAll(".faq-item").forEach(item => {
      item.addEventListener("click", () => {
        item.classList.toggle("active");
      });
    });
  </script>
</body>
</html>
