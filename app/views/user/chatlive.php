<div class="title-section">
    <h1>Chat Live</h1>
    <p>Berkomunikasi langsung dengan admin</p>
</div>

<div class="chat-container">
    <div id="welcome-screen" class="welcome-screen">
        <h3>Halo, <?= $_SESSION['full_name']; ?> 👋</h3>
        <p>Selamat datang di layanan Chat Live Spiritualitas.</p>
        <button id="start-chat-btn">Start New Conversation</button>
    </div>

    <div id="chat-interface" class="d-none">
        <div id="chat-box" style="height:300px; overflow-y:auto; border:1px solid #ccc; margin-bottom:10px;"></div>
        <div class="chat-input-area">
            <input type="text" id="message" placeholder="Tulis pesan..." />
            <button type="button" id="send-btn">Kirim</button>
        </div>
    </div>
</div>

<script>
let conn;
const username = <?= isset($username) ? json_encode($username) : json_encode("Guest"); ?>;



document.addEventListener('DOMContentLoaded', function () {
    // Bagian ini tidak berubah, semua elemen UI Anda tetap sama
    const startBtn = document.getElementById("start-chat-btn");
    const welcomeScreen = document.getElementById("welcome-screen");
    const chatInterface = document.getElementById("chat-interface");
    const chatBox = document.getElementById("chat-box");
    const sendBtn = document.getElementById("send-btn");
    const messageInput = document.getElementById("message");

    // --- LOGIKA BARU DIMULAI DI SINI ---

    async function connectWebSocket() {
        
        conn = new WebSocket("ws://localhost:8080");

        conn.onopen = function () {
            console.log("✅ WebSocket connected.");
            sendBtn.disabled = false;
            // Kirim pesan identifikasi ke server
            conn.send(JSON.stringify({
                type: 'init',
                role: 'user',
                username: username
            }));
        };

        conn.onerror = function (e) {
            console.error("❌ WebSocket error", e);
            alert("Gagal menyambung ke server.");
            sendBtn.disabled = true;
        };

        conn.onmessage = function(e) {
            const data = JSON.parse(e.data);
            if (data.username !== username) {
                const senderName = data.sender_role === 'admin' ? 'Admin' : data.username;
                appendMessage(senderName, data.message, 'other');
            }
        };
    }
    
    function appendMessage(sender, message, bubbleType) {
        let bubbleClass = bubbleType === 'user' ? 'user-bubble' : 'other-bubble';
        let bubble = `
            <div class="message-bubble ${bubbleClass}">
                <b>${sender}:</b> ${message}
            </div>
        `;
        chatBox.innerHTML += bubble;
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function sendMessage() {
        const message = messageInput.value.trim();
        if (!conn || conn.readyState !== 1 || message === "") {
            return;
        }

        conn.send(JSON.stringify({
            type: 'chat',
            sender_role: 'user',
            username: username,
            message: message
        }));

        appendMessage('Anda', message, 'user');
        messageInput.value = '';
    }

    startBtn.addEventListener("click", function () {
        welcomeScreen.classList.add("d-none");
        chatInterface.classList.remove("d-none");
        connectWebSocket(); 
    });

    sendBtn.addEventListener("click", sendMessage);
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
});
</script>

<style>
.message-bubble { border-radius: 10px; padding: 10px; margin-bottom: 10px; max-width: 80%; margin-left: auto; }
.user-bubble { background-color: #dcf8c6; float: right; clear: both; } 
.other-bubble { background-color: #ffffff; float: left; clear: both; border: 1px solid #eee; } 
</style>