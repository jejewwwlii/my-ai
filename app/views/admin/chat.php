<div id="page-content-wrapper">
    <div class="container-fluid">
        <div class="row mb-4 text-center">
            <div class="col-md-6 col-lg-6">
                <div class="panel-card stats-card">
                    <h4>Total Messages</h4>
                    <h2><?= $total_messages ?? 0; ?></h2>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="panel-card stats-card">
                    <h4>Unread Messages</h4>
                    <h2><?= $unread_messages ?? 0; ?></h2>
                </div>
            </div>
        </div>

        <div class="row chat-section">
            <div class="col-md-4 chat-list">
                <div class="panel-card">
                    <h5 class="card-header">Daftar Percakapan</h5>
                    <ul class="list-group list-group-flush" id="chat-list-container">
                        <?php
                        // Logika untuk menangani hasil query yang tidak konsisten dari MyQuery
                        if (!empty($chat_list) && isset($chat_list['id'])) {
                            $chat_list = [$chat_list]; // Bungkus baris tunggal menjadi sebuah daftar
                        }
                        ?>

                        <?php if (empty($chat_list)): ?>
                            <li class="list-group-item">Tidak ada chat.</li>
                        <?php else: ?>
                            <?php foreach ($chat_list as $chat): ?>
                                <?php
                                    $userName = ($chat['sender'] !== 'Admin') ? $chat['sender'] : $chat['recipient'];
                                ?>
                                <li class="list-group-item chat-item" data-username="<?= htmlspecialchars($userName); ?>" style="cursor:pointer;">
                                    <strong><?= htmlspecialchars($userName); ?></strong>
                                    <p class="mb-0 text-muted"><?= substr(htmlspecialchars($chat['message']), 0, 30); ?>...</p>
                                    <small class="text-muted float-right"><?= date('H:i', strtotime($chat['timestamp'])); ?></small>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="col-md-8 chat-detail">
                <div class="panel-card" id="chat-window">
                    <div class="empty-state text-center" id="empty-chat-state">
                        <p>Pilih chat dari daftar untuk melihat isi pesan</p>
                    </div>

                    <div class="chat-content d-none" id="active-chat-content">
                        <div class="chat-header">
                            <h5 id="chat-with-username"></h5>
                        </div>
                        <div class="chat-messages" id="chat-messages-box">
                            </div>
                        <div class="chat-input-area mt-3">
                            <input type="text" id="admin-message-input" class="form-control" placeholder="Ketik balasan..." disabled>
                            <button class="btn btn-primary mt-2 w-100" id="admin-send-btn" disabled>Kirim</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatListItems = document.querySelectorAll('.chat-item');
    const emptyState = document.getElementById('empty-chat-state');
    const activeChat = document.getElementById('active-chat-content');
    const chatHeader = document.getElementById('chat-with-username');
    const messagesBox = document.getElementById('chat-messages-box');
    const messageInput = document.getElementById('admin-message-input');
    const sendBtn = document.getElementById('admin-send-btn');

    let currentUsername = null;
    const BASE_URL = "<?= BASE_URL; ?>"; 

    async function loadMessages(username) {
        currentUsername = username;
        
        emptyState.classList.add('d-none');
        activeChat.classList.remove('d-none');
        chatHeader.innerText = `Chat dengan ${username}`;
        messageInput.placeholder = `Ketik balasan untuk ${username}...`;
        messageInput.disabled = false;
        sendBtn.disabled = false;

        // Mengambil riwayat chat via AJAX ke controller
        const response = await fetch(`${BASE_URL}/admin/chat/getMessages/${username}`);
        const messages = await response.json();

        // Menampilkan pesan-pesan ke layar
        messagesBox.innerHTML = '';
        messages.forEach(msg => {
            appendMessage(msg, msg.sender === 'admin' ? 'Admin' : msg.username);
        });
    }
    
    // Fungsi untuk menambahkan bubble pesan ke kotak chat
    function appendMessage(msg, senderName) {
        const messageClass = msg.sender === 'Admin' ? 'admin-bubble' : 'user-bubble';
        const bubble = `
            <div class="message-bubble ${messageClass}">
                <strong>${msg.sender}:</strong>
                <p class="mb-0">${msg.message}</p>
            </div>`;
        messagesBox.innerHTML += bubble;
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    // Memberi event listener untuk setiap item di daftar chat
    chatListItems.forEach(item => {
        item.addEventListener('click', function () {
            // Menandai item yang aktif
            chatListItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            
            const username = this.dataset.username;
            loadMessages(username);
        });
    });

    // --- KONEKSI WEBSOCKET UNTUK ADMIN ---
    const conn = new WebSocket('ws://localhost:8080');

    conn.onopen = function(e) {
        console.log("Koneksi admin ke WebSocket berhasil!");
        // Mengidentifikasi diri sebagai admin ke server
        conn.send(JSON.stringify({type: 'init', role: 'admin'}));
    };

    conn.onmessage = function(e) {
        const data = JSON.parse(e.data);
        if (data.type !== 'chat') return;

        // --- LOGIKA REAL-TIME UNTUK DAFTAR CHAT ---
        const chatListContainer = document.getElementById('chat-list-container');
        let existingItem = document.querySelector(`.chat-item[data-username="${data.username}"]`);

        if (existingItem) {
            // Jika user sudah ada di daftar, pindahkan ke atas dan update pesannya
            existingItem.querySelector('p').innerText = data.message.substring(0, 30) + '...';
            chatListContainer.prepend(existingItem);
        } else if (data.sender_role === 'user') {
            // Jika user baru dan bukan admin, buat item daftar baru
            const newItem = document.createElement('li');
            newItem.className = 'list-group-item chat-item';
            newItem.dataset.username = data.username;
            newItem.style.cursor = 'pointer';
            newItem.innerHTML = `
                <strong>${data.username}</strong>
                <p class="mb-0 text-muted">${data.message.substring(0, 30)}...</p>
                <small class="text-muted float-right">${new Date().toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' })}</small>
            `;
            // Tambahkan event listener ke item baru
            newItem.addEventListener('click', function() {
                chatListItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                loadMessages(this.dataset.username);
            });
            chatListContainer.prepend(newItem);
        }

         // Jika pesan yang masuk adalah untuk user yang chatnya sedang dibuka
        if (data.username === currentUsername || data.recipient === currentUsername) {
            appendMessage(data, data.sender_role === 'admin' ? 'Admin' : data.username);
        }
    };
    
    // Fungsi untuk mengirim pesan dari admin
    function sendMessage() {
        const message = messageInput.value.trim();
        if (message === '' || !currentUsername) return;

        const data = {
            type: 'chat',
            sender_role: 'admin', // Menggunakan sender_role agar konsisten dengan server
            message: message,
            recipient: currentUsername // Mengirim ke user yang chatnya sedang dibuka
        };

        conn.send(JSON.stringify(data));
        messageInput.value = '';
    }

    sendBtn.addEventListener('click', sendMessage);
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
});
</script>

<style>
/* Anda bisa memindahkan style ini ke file CSS utama Anda */
.chat-messages {
    height: 450px;
    overflow-y: auto;
    border: 1px solid #ddd;
    padding: 15px;
    display: flex;
    flex-direction: column;
}
.message-bubble {
    border-radius: 15px;
    padding: 10px 15px;
    margin-bottom: 10px;
    max-width: 75%;
    word-wrap: break-word;
}
.user-bubble {
    background-color: #f1f0f0;
    align-self: flex-start;
}
.admin-bubble {
    background-color: #0d6efd;
    color: white;
    align-self: flex-end;
}
.list-group-item.active {
    background-color: #e7f1ff;
    border-color: #0d6efd;
}
</style>