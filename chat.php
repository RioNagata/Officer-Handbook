<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="chat-container">
    <div id="chat-box" class="chat-box"></div>
    <input type="text" id="msg" placeholder="Type a message..." />
    <button id="send-btn">Send</button>
</div>

<style>
.chat-container { max-width: 700px; margin: 30px auto; }
.chat-box { border: 1px solid #ccc; padding: 15px; height: 400px; overflow-y: auto; background: #f7f7f7; border-radius: 8px; }
.chat-message { margin-bottom: 10px; }
.chat-message b { color: #007bff; }
#msg { width: 80%; padding: 10px; margin-top: 10px; border-radius: 6px; border: 1px solid #ccc; }
#send-btn { padding: 10px 20px; border: none; background: #007bff; color: white; border-radius: 6px; cursor: pointer; }
#send-btn:hover { background: #0056b3; }
</style>

<script>
const chatBox = document.getElementById('chat-box');
const msgInput = document.getElementById('msg');
const sendBtn = document.getElementById('send-btn');

function fetchMessages() {
    fetch('fetch_messages.php')
        .then(res => res.json())
        .then(data => {
            chatBox.innerHTML = data.map(m => `
                <div class="chat-message">
                    <b>${m.username}</b>: ${m.message} <small>${m.created_at}</small>
                </div>
            `).join('');
            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

function sendMessage() {
    const msg = msgInput.value.trim();
    if (!msg) return;

    fetch('send_message.php', {
        method: 'POST',
        body: new URLSearchParams({message: msg})
    }).then(res => res.json())
      .then(data => {
          if (data.success) msgInput.value = '';
          fetchMessages();
      });
}

sendBtn.addEventListener('click', sendMessage);
msgInput.addEventListener('keypress', e => { if (e.key === 'Enter') sendMessage(); });

// Poll messages every 2 seconds
setInterval(fetchMessages, 2000);
fetchMessages();
</script>
