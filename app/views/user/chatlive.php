<div class="title-section">
    <h1>Chat Live</h1>
    <p>Berkomunikasi langsung dengan admin kami</p>
</div>

<div class="chat-container">
    <div id="welcome-screen">
        <div class="welcome-content">
            <h3>Halo, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Tamu'); ?> </h3>
            <p>Selamat datang di layanan Chat Live. Kami siap membantu Anda.</p>
            <button id="start-chat-btn">
                <i class="fa-solid fa-comments"></i>
                Mulai Percakapan
            </button>
        </div>
    </div>

    <div id="chat-interface" class="d-none">
        <div class="chat-header">
            <div class="header-content">
            <div class="status-indicator <?= $is_online ? 'online' : 'offline'; ?>"></div>
            <div>
                <p class="header-title">Live Support</p>
                <p class="header-status">
                    <?php if ($is_online): ?>
                        Admin kami sedang online
                    <?php else: ?>
                        Anda akan terhubung dengan Bot
                    <?php endif; ?>
                </p>
            </div>
        </div>
        </div>
        <div id="chat-messages" class="chat-messages">
            </div>
        <div class="chat-input-area">
            <input type="text" id="message-input" placeholder="Ketik pesan Anda di sini..." />
            <button type="button" id="send-btn"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script> 
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startBtn = document.getElementById("start-chat-btn");
    const welcomeScreen = document.getElementById("welcome-screen");
    const chatInterface = document.getElementById("chat-interface");
    const chatMessages = document.getElementById("chat-messages");
    const sendBtn = document.getElementById("send-btn");
    const messageInput = document.getElementById("message-input");

    const username = <?= json_encode($_SESSION['full_name'] ?? 'Guest'); ?>;
    let conn;

    // Fungsi untuk menampilkan pesan di chat box
    function appendMessage(sender, message, isUser) {
        const bubbleClass = isUser ? 'user-bubble' : 'other-bubble';
        const senderName = isUser ? 'Anda' : (sender === 'Admin Bot' ? 'Bot' : 'Admin');
        
        const messageElement = document.createElement('div');
        messageElement.className = `message-bubble ${bubbleClass}`;
        messageElement.innerHTML = `<b>${senderName}</b><p>${message}</p>`;
        
        chatMessages.appendChild(messageElement);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Fungsi untuk mengambil dan menampilkan riwayat chat
    async function loadChatHistory() {
        try {
            const response = await fetch("<?= BASE_URL; ?>user/chatlive/getHistory");
            const messages = await response.json();
            
            chatMessages.innerHTML = ''; 
            messages.forEach(msg => {
                const isUser = msg.sender === username;
                appendMessage(msg.sender, msg.message, isUser);
            });
        } catch (error) {
            console.error("Gagal memuat riwayat chat:", error);
        }
    }

    // Fungsi untuk mengirim pesan
    function sendMessage() {
        const message = messageInput.value.trim();
        if (!conn || conn.readyState !== WebSocket.OPEN || message === "") {
            return;
        }

        const data = {
            type: 'chat',
            sender_role: 'user',
            username: username,
            message: message
        };

        conn.send(JSON.stringify(data));
        appendMessage(username, message, true);
        messageInput.value = '';
    }

    // Fungsi untuk koneksi WebSocket
    function connectWebSocket() {
        conn = new WebSocket("ws://localhost:8080");

        conn.onopen = function () {
            console.log("✅ WebSocket connected.");
            sendBtn.disabled = false;
            conn.send(JSON.stringify({
                type: 'init',
                role: 'user',
                username: username
            }));
        };

        conn.onerror = function (e) {
            console.error("❌ WebSocket error", e);
            appendMessage('System', 'Gagal menyambung ke server chat.', false);
            sendBtn.disabled = true;
        };

        conn.onmessage = function(e) {
            const data = JSON.parse(e.data);
            if (data.username !== username) {
                appendMessage(data.sender, data.message, false);
            }
        };

        conn.onclose = function() {
            console.log("WebSocket disconnected. Mencoba menyambung kembali dalam 5 detik...");
            setTimeout(connectWebSocket, 5000);
        };
    }

    // Event listener untuk tombol mulai
    startBtn.addEventListener("click", function () {
        welcomeScreen.classList.add("d-none");
        chatInterface.classList.remove("d-none");
        loadChatHistory();
        connectWebSocket();
    });

    sendBtn.addEventListener("click", sendMessage);
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });
});
</script>


