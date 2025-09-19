<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
?>
<footer>
  &copy; 2025 Rio Nagata. All rights reserved.
</footer>

<!-- Chat widget -->
<div id="chat-container">
  <div id="chat-header">💬 Chat</div>
  <div id="chat-messages"></div>
  <div id="chat-input">
    <input type="text" id="chat-text" placeholder="Type a message...">
    <button id="chat-send">Send</button>
  </div>
</div>

<style>
/* Chat widget styles */
#chat-container {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 400px;
  max-height: 500px;
  background: #fff;
  border: 1px solid #ccc;
  border-radius: 10px;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  z-index: 9999;
  font-family: sans-serif;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
#chat-header {
  background: #007bff;
  color: white;
  padding: 12px;
  font-weight: bold;
  cursor: pointer;
}
#chat-messages {
  flex: 1;
  padding: 10px;
  overflow-y: auto;
}
#chat-input {
  display: flex;
  border-top: 1px solid #ccc;
}
#chat-input input {
  flex: 1;
  padding: 10px;
  border: none;
  outline: none;
}
#chat-input button {
  padding: 10px 14px;
  background: #007bff;
  border: none;
  color: white;
  cursor: pointer;
}

/* Messages */
.message {
  margin-bottom: 10px;
  max-width: 70%;
  padding: 8px 12px;
  border-radius: 12px;
  line-height: 1.4;
  clear: both;
  display: inline-block;
}
.message .time {
  font-size: 11px;
  color: #555;
  margin-left: 6px;
}

/* Alignment */
.message.right {
  background-color: #007bff;
  color: white;
  float: right;
  text-align: right;
}
.message.left {
  background-color: #f1f1f1;
  color: #333;
  float: left;
  text-align: left;
}
</style>

<script>
const chatHeader = document.getElementById('chat-header');
const chatMessages = document.getElementById('chat-messages');
const chatText = document.getElementById('chat-text');
const chatSend = document.getElementById('chat-send');

let lastId = 0;
let chatOpen = true;
const username = '<?= addslashes($username) ?>';

// Toggle chat visibility
chatHeader.addEventListener('click', () => {
  chatOpen = !chatOpen;
  chatMessages.style.display = chatOpen ? 'block' : 'none';
  document.getElementById('chat-input').style.display = chatOpen ? 'flex' : 'none';
});

// Send message
chatSend.addEventListener('click', sendMessage);
chatText.addEventListener('keypress', (e) => { if (e.key === 'Enter') sendMessage(); });

function sendMessage() {
  const msg = chatText.value.trim();
  if (!msg) return;

  fetch('chat.php?action=send', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: `message=${encodeURIComponent(msg)}`
  }).then(() => {
    chatText.value = '';
    fetchMessages();
  });
}

function fetchMessages() {
  fetch('chat.php?action=fetch&last_id=' + lastId)
    .then(res => res.json())
    .then(data => {
      data.forEach(m => {
        const div = document.createElement('div');
        div.classList.add('message');
        div.classList.add(m.username === username ? 'right' : 'left');
        div.innerHTML = `<strong>${m.username}:</strong> ${m.message} <span class="time">[${m.time}]</span>`;
        chatMessages.appendChild(div);
        lastId = m.id;
      });
      chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}

// Polling every 2 seconds
setInterval(fetchMessages, 2000);
fetchMessages();
</script>
