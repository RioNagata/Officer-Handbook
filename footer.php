<?php
session_start();
require_once "config.php"; // Make sure this sets $mysqli
?>

<footer>
  &copy; 2025 Rio Nagata. All rights reserved.
</footer>

<!-- Chat Toggle Button -->
<div id="chat-toggle">💬 Chat</div>

<!-- Chat Popup -->
<div id="chat-popup" class="hidden">
  <div id="chat-header">
    <span>Chat</span>
    <button id="chat-close">✖</button>
  </div>
  <div id="chat-container">
    <div id="chat-sidebar">
      <h3 class="sidebar-title">Chats</h3>
      <div class="chat-item active" data-mode="public">🌍 Public Chat</div>

      <!-- ✅ ✅ FIXED DIRECT MESSAGES SECTION -->
      <h4 class="sidebar-subtitle">Direct Messages</h4>
      <div id="dm-list"></div>
    </div>

    <div id="chat-main">
      <div id="chat-messages"></div>
      <form id="chat-form">
        <input type="text" id="chat-input" placeholder="Type your message..." autocomplete="off">
        <button type="submit">Send</button>
      </form>
    </div>
  </div>
</div>

<style>
  #chat-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #007bff;
    color: #fff;
    padding: 12px 18px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    z-index: 1000;
  }

  #chat-popup {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 400px;
    height: 500px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    z-index: 1000;
  }

  #chat-popup.hidden {
    display: none;
  }

  #chat-header {
    background: #007bff;
    color: #fff;
    padding: 10px;
    display: flex;
    justify-content: space-between;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  #chat-container {
    display: flex;
    flex: 1;
    overflow: hidden;
  }

  #chat-sidebar {
    width: 35%;
    border-right: 1px solid #ddd;
    overflow-y: auto;
    padding: 10px;
    background: #f9f9f9;
  }

  #chat-main {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  #chat-messages {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
    font-size: 14px;
  }

  #chat-form {
    display: flex;
    border-top: 1px solid #ddd;
  }

  #chat-input {
    flex: 1;
    padding: 10px;
    border: none;
  }

  #chat-form button {
    padding: 10px;
    background: #007bff;
    color: #fff;
    border: none;
  }

  .sidebar-title {
    margin: 0 0 10px;
    font-size: 16px;
    font-weight: bold;
  }

  .sidebar-subtitle {
    margin: 15px 0 5px;
    font-size: 13px;
    color: #666;
    text-transform: uppercase;
  }

  .chat-item {
    padding: 8px 12px;
    margin-bottom: 5px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s;
    font-size: 14px;
  }

  .chat-item:hover {
    background: #eee;
  }

  .chat-item.active {
    background: #007bff;
    color: white;
    font-weight: bold;
  }

  .chat-item.disabled {
    opacity: 0.5;
    pointer-events: none;
  }
  .chat-item.has-new {
  background: #ffdf88 !important;
  font-weight: bold;
}
.chat-item.has-new::after {
  content: "•";
  color: blue;
  font-size: 20px;
  margin-left: 6px;
}
</style>

<script>
  const loggedInUserId = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
  const chatToggle = document.getElementById("chat-toggle");
  const chatPopup = document.getElementById("chat-popup");
  const chatClose = document.getElementById("chat-close");


  chatToggle.addEventListener("click", () => {
    chatPopup.classList.toggle("hidden");
  });

  chatClose.addEventListener("click", () => {
    chatPopup.classList.add("hidden");
  });

  document.querySelectorAll('.chat-item').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.chat-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
    });
  });
</script>

<script>
let chatMode = "public";
let recipientId = null;

// ✅ Track last message count per chat (public + each DM user)
let lastMessageCounts = { public: 0 };

// Send message
document.getElementById("chat-form").addEventListener("submit", async (e) => {
  e.preventDefault();
  const input = document.getElementById("chat-input");
  const message = input.value.trim();
  if (!message) return;

  const formData = new FormData();
  formData.append("message", message);
  formData.append("is_public", chatMode === "public" ? 1 : 0);
  if (chatMode === "dm" && recipientId) {
    formData.append("recipient_id", recipientId);
  }

  await fetch("send_message.php", { method: "POST", body: formData });
  input.value = "";
  loadMessages();
});

// ✅ Load messages (public or DM)
async function loadMessages() {
  let url = "get_messages.php?mode=" + chatMode;
  if (chatMode === "dm" && recipientId) {
    url += "&recipient_id=" + recipientId;
  }

  const res = await fetch(url);
  const data = await res.json();
  const container = document.getElementById("chat-messages");

  if (data.length) {
    const latest = data[data.length - 1]; // Get the most recent message
    
    // ✅ Only highlight if it's NOT the logged-in user's own message
    highlightIncomingChat(latest);
  }

  container.innerHTML = data.map(
    msg => `<div><strong>${msg.username}</strong> [${msg.time}]: ${msg.message}</div>`
  ).join("");

  container.scrollTop = container.scrollHeight;
}


// ✅ Highlight correct chat tab when new message arrives
function highlightIncomingChat(latestMessage) {
  // Don't highlight for the sender
  if (latestMessage.sender_id == loggedInUserId) return;

  // Public chat
  if (!latestMessage.recipient_id) {
    const publicItem = document.querySelector('.chat-item[data-mode="public"]');
    if (publicItem && !publicItem.classList.contains("active")) {
      publicItem.classList.add("has-new");
    }
    return;
  }

  // Direct Message
  const dmItem = document.querySelector(`.chat-item[data-user="${latestMessage.sender_id}"]`);
  if (dmItem && !dmItem.classList.contains("active")) {
    dmItem.classList.add("has-new");
  }
}


// ✅ Load DM users dynamically
async function loadDMUsers() {
  const res = await fetch("get_dm_users.php");
  const users = await res.json();
  const dmList = document.getElementById("dm-list");

  if (!users.length) {
    dmList.innerHTML = '<div class="chat-item disabled">No other users</div>';
    return;
  }

  dmList.innerHTML = users
    .map(user => 
      `<div class="chat-item" data-user="${user.id}">👤 ${user.username}</div>`
    )
    .join("");

  bindChatClicks();
}

// ✅ Bind sidebar click logic for public + DM
function bindChatClicks() {
  document.querySelectorAll('.chat-item').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.chat-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      item.classList.remove('has-new'); // ✅ Clear highlight

      if (item.dataset.mode === "public") {
        chatMode = "public";
        recipientId = null;
      } else {
        chatMode = "dm";
        recipientId = item.dataset.user;
      }

      loadMessages();
    });
  });
}

// ✅ First-time setup
bindChatClicks();
loadDMUsers();
loadMessages();

// ✅ Auto-refresh
setInterval(loadDMUsers, 5000);
setInterval(loadMessages, 3000);
</script>
