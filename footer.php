<?php
session_start();
require_once "config.php"; // Make sure this sets $mysqli
?>

<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-logo-section">
      <h2 class="footer-heading">Officer Essentials Hub</h2>
      <p class="footer-text">
        Bringing people together through conversation and creativity. Designed with 💬 and code.
      </p>
    </div>


    <ul class="footer-nav">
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
</ul>

  </div>
</footer>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">



<!-- Chat Toggle Button -->
<div id="chat-toggle">💬 Chat</div>
<div id="toast-container"></div>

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

  #toast-container {
    position: fixed;
    bottom: 30px;
    right: 20px;
    z-index: 2000;
  }

  .toast {
    background: #333;
    color: #fff;
    padding: 10px 16px;
    margin-top: 10px;
    border-radius: 6px;
    font-size: 14px;
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.4s ease;
  }

  .toast.show {
    opacity: 1;
    transform: translateX(0);
  }

  .site-footer {
  background: linear-gradient(135deg, #1f1c2c, #007bff);
  color: #f5f5f5;
  padding: 60px 20px;
  font-family: 'Poppins', sans-serif;
  box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.2);
}

.footer-container {
  max-width: 1100px;
  margin: 0 auto;
  text-align: center;
}

.footer-logo-section {
  margin-bottom: 30px;
}

.footer-logo {
  width: 120px;
  margin-bottom: 15px;
  filter: brightness(0) invert(1);
}

.footer-text {
  font-size: 15px;
  line-height: 1.6;
  max-width: 480px;
  margin: 0 auto;
  color: #d8e2ff;
}

.footer-nav .has-submenu {
  position: relative;
  overflow: visible;
}

.footer-nav {
  list-style: none;
  padding: 0;
  margin: 30px 0;
  display: flex;
  justify-content: center;
  z-index: 2000; 
  flex-wrap: wrap;
  gap: 18px;
}

.footer-nav a {
  color: #e2e6ff;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s, transform 0.2s;
}

.footer-nav a:hover {
  color: #fff;
  transform: translateY(-2px);
}

/* --- Footer Submenu (Desktop) --- */
.footer-nav .submenu {
  display: none;
  position: absolute;
  background: rgba(0, 0, 0, 0.85);
  padding: 0.5rem 0;
  border-radius: 8px;
  list-style: none;
  min-width: 180px;
  top: 100%;
  left: 0;
  z-index: 1000;
}

.footer-nav .submenu li {
  margin: 0;
}

.footer-nav .submenu a {
  display: block;
  padding: 0.6rem 1rem;
  color: #e2e6ff;
  text-decoration: none;
  transition: background 0.3s;
}

.footer-nav .submenu a:hover {
  background: #007bff;
  color: #fff;
}

/* Show submenu on hover (desktop only) */
@media (min-width: 769px) {
  .footer-nav .has-submenu:hover .submenu {
    display: block;
  }
}


.footer-bottom {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  padding-top: 25px;
  margin-top: 35px;
  font-size: 14px;
  color: #d0d8ff;
}

.social-icons {
  list-style: none;
  display: flex;
  gap: 15px;
  padding: 0;
  margin: 0;
}

.social-icons a {
  width: 42px;
  height: 42px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255, 255, 255, 0.4);
  border-radius: 50%;
  color: #e6eaff;
  font-size: 18px;
  transition: all 0.3s;
}

.social-icons a:hover {
  background: #fff;
  color: #007bff;
  border-color: #fff;
}

/* Responsive */
@media (max-width: 600px) {
  .footer-nav {
    flex-direction: column;
    gap: 10px;
  }
  .footer-bottom {
    flex-direction: column;
  }
}

footer {
  background: linear-gradient(135deg, #1f1c2c, #928dab);
  color: #fff;
  padding: 30px 20px;
  text-align: center;
  border-top: 3px solid rgba(255, 255, 255, 0.1);
  position: relative;
}

/* --- Footer submenu mobile toggle --- */
.footer-nav .has-submenu.open .submenu {
  display: block;
  position: static;
  transform: none;
  background: rgba(0, 0, 0, 0.8);
  margin-top: 8px;
  border-radius: 8px;
}

@media (max-width: 768px) {
  .footer-nav .submenu {
    position: static;
    transform: none;
    background: rgba(0, 0, 0, 0.8);
    margin-top: 8px;
    display: none;
  }

  .footer-nav .has-submenu.open .submenu {
    display: block;
  }

  .footer-nav .has-submenu > a::after {
    content: " ▼";
    font-size: 0.8rem;
  }
}

/* Copyright text */
.footer-copy {
  font-size: 13px;
  opacity: 0.8;
  margin-top: 10px;
}

.footer-heading {
  font-size: 1.6rem;
  font-weight: 700;
  margin-bottom: 12px;
  color: #ffffff;
  letter-spacing: 0.5px;
  text-shadow: 0 1px 3px rgba(0,0,0,0.3);
}

</style>
<script>
// --- Footer submenu toggle (mobile + desktop) ---
document.querySelectorAll('.footer-nav .has-submenu > a').forEach(link => {
  link.addEventListener('click', e => {
    const parentLi = link.parentElement;
    const submenu = parentLi.querySelector('.submenu');

    // If submenu exists, prevent page navigation and toggle open state
    if (submenu) {
      e.preventDefault();

      // Close any other open submenu
      document.querySelectorAll('.footer-nav .has-submenu.open').forEach(openItem => {
        if (openItem !== parentLi) openItem.classList.remove('open');
      });

      // Toggle this submenu
      parentLi.classList.toggle('open');
    }
  });
});
</script>


<script>
const loggedInUserId = Number(<?= json_encode($_SESSION['user_id'] ?? 0) ?>);
const chatToggle = document.getElementById("chat-toggle");
const chatPopup = document.getElementById("chat-popup");
const chatClose = document.getElementById("chat-close");

chatToggle.addEventListener("click", () => {
  chatPopup.classList.toggle("hidden");
});
chatClose.addEventListener("click", () => {
  chatPopup.classList.add("hidden");
});

// --- Chat Logic ---
let chatMode = "public";
let recipientId = null;

// Stores last seen message id for each chat
let lastSeenMsgIds = {}; // e.g. {public: 123, dm_4: 456}

// 🧠 Track shown notifications (so they don't reappear on refresh)
let shownNotifications = JSON.parse(sessionStorage.getItem("shownNotifications") || "[]");

function markNotificationShown(msgId) {
  shownNotifications.push(msgId);
  sessionStorage.setItem("shownNotifications", JSON.stringify(shownNotifications));
}

function hasNotificationBeenShown(msgId) {
  return shownNotifications.includes(msgId);
}

function getChatKey(mode, id) {
  return mode === "public" ? "public" : `dm_${id}`;
}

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

async function loadMessages() {
  let url = "get_messages.php?mode=" + chatMode;
  if (chatMode === "dm" && recipientId) {
    url += "&recipient_id=" + recipientId;
  }

  let res = await fetch(url);
  let data = await res.json();
  let container = document.getElementById("chat-messages");
  let key = getChatKey(chatMode, recipientId);

  let latestMsgId = data.length ? Number(data[data.length-1].id) : null;
  let prevMsgId = lastSeenMsgIds[key] || 0;

  let newMessages = data.filter(msg => Number(msg.id) > prevMsgId);

  // ✅ Show notification only once per message
  newMessages.forEach(msg => {
    let senderId = Number(msg.sender_id);
    let recipientIdMsg = msg.recipient_id === null ? null : Number(msg.recipient_id);

    if (hasNotificationBeenShown(msg.id)) return;

    // --- Public messages ---
    if (recipientIdMsg === null && senderId !== loggedInUserId) {
      highlightIncomingChat(msg, 'public');
      markNotificationShown(msg.id);
    }

    // --- Direct messages ---
    if (recipientIdMsg !== null &&
        recipientIdMsg === loggedInUserId &&
        senderId !== loggedInUserId) {
      highlightIncomingChat(msg, 'dm');
      markNotificationShown(msg.id);
    }
  });

  lastSeenMsgIds[key] = latestMsgId || prevMsgId;

  container.innerHTML = data.map(
    msg => `<div><strong>${msg.username}</strong> [${msg.time}]: ${msg.message}</div>`
  ).join("");
  container.scrollTop = container.scrollHeight;
}

// Highlight and toast
function highlightIncomingChat(msg, type) {
  if (type === "public") {
    const publicItem = document.querySelector('.chat-item[data-mode="public"]');
    if (publicItem && !publicItem.classList.contains("has-new")) {
      publicItem.classList.add("has-new");
    }
    showToast(`New public message from ${msg.username}: ${msg.message}`);
  }

  if (type === "dm") {
    const dmItem = document.querySelector(`.chat-item[data-user="${msg.sender_id}"]`);
    if (dmItem && !dmItem.classList.contains("has-new")) {
      dmItem.classList.add("has-new");
    }
    showToast(`New DM from ${msg.username}: ${msg.message}`);
  }
}

async function loadDMUsers() {
  const res = await fetch("get_dm_users.php");
  const users = await res.json();
  const dmList = document.getElementById("dm-list");

  if (!users.length) {
    dmList.innerHTML = '<div class="chat-item disabled">No other users</div>';
    return;
  }

  dmList.innerHTML = users.map(user =>
    `<div class="chat-item" data-mode="dm" data-user="${user.id}">👤 ${user.username}</div>`
  ).join("");

  bindChatClicks();
}

function showToast(message) {
  const container = document.getElementById("toast-container");
  const toast = document.createElement("div");
  toast.className = "toast";
  toast.textContent = message;
  container.appendChild(toast);

  setTimeout(() => { toast.classList.add("show"); }, 10);
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

function bindChatClicks() {
  document.querySelectorAll('.chat-item').forEach(item => {
    item.onclick = () => {
      document.querySelectorAll('.chat-item').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      item.classList.remove('has-new');
      if (item.dataset.mode === "public") {
        chatMode = "public";
        recipientId = null;
      } else {
        chatMode = "dm";
        recipientId = item.dataset.user;
      }
      loadMessages();
    };
  });
}

// Initial load
loadDMUsers();
loadMessages();

// Polling to detect new messages and new users
setInterval(loadDMUsers, 5000);
setInterval(loadMessages, 3000);
</script>
