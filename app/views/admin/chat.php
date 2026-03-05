<div id="page-content-wrapper">
    <div class="container-fluid">
        
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="panel-card stats-card text-center">
                    <h4>Total Messages</h4>
                    <h2><?= $total_messages ?? 0; ?></h2>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="panel-card stats-card text-center">
                    <h4>Unread Messages</h4>
                    <h2><?= $unread_messages ?? 0; ?></h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="ac-container">
                    <div class="ac-list-panel">

                        <div class="ac-top-actions">
                            <select id="chat-search-select" class="form-control"></select>
                        </div>

                        <div class="ac-list-header">
                            <h5>Percakapan Pengguna</h5>
                        </div>
                        <div class="ac-list-body" id="chat-list-container">
                            <?php
                                if (!empty($chat_list) && !isset($chat_list[0])) {
                                    $chat_list = [$chat_list];
                                }
                            ?>
                            <?php if (empty($chat_list)): ?>
                                <div class="ac-no-chats">Tidak ada percakapan.</div>
                            <?php else: ?>
                                <?php foreach ($chat_list as $chat): 
                                    $userName = ($chat['sender'] !== 'Admin') ? $chat['sender'] : $chat['recipient'];
                                ?>
                                    <div class="ac-item" data-username="<?= htmlspecialchars($userName); ?>">
                                        <div class="ac-avatar">
                                            <?= strtoupper(substr($userName, 0, 1)); ?>
                                        </div>

                                        <div class="ac-item-content">
                                            <!-- Baris 1: hanya nama -->
                                            <div class="ac-item-row">
                                                <span class="ac-name"><?= htmlspecialchars($userName); ?></span>
                                            </div>

                                            <!-- Baris 2: pesan kiri, jam + badge kanan -->
                                            <div class="ac-item-row ac-msg-row">
                                                <span class="ac-msg">
                                                    <?= substr(htmlspecialchars($chat['message']), 0, 30); ?>...
                                                </span>

                                                <div class="ac-right-meta">
                                                    <?php if (!empty($chat['unread_count'])): ?>
                                                        <span class="ac-badge"><?= $chat['unread_count']; ?></span>
                                                    <?php endif; ?>
                                                    <span class="ac-time"><?= date('H:i', strtotime($chat['timestamp'])); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="ac-detail-panel">
                        <div class="ac-empty-state" id="empty-chat-state">
                            <div class="ac-empty-content">
                                <i class="fa-solid fa-inbox" style="font-size: 80px; color: #ddd;"></i>
                                <h4 style="margin-top: 20px;">Tidak Ada Percakapan Terpilih</h4>
                                <p>Pilih salah satu percakapan dari daftar untuk menampilkannya di sini.</p>
                            </div>
                        </div>
                        <div class="ac-active-window d-none" id="active-chat-content">
                            <div class="ac-header">
                                <!-- <div class="ac-profile-pic">U</div> -->
                                <h5 id="chat-with-username"></h5>
                            </div>
                            <div class="ac-messages-body" id="chat-messages-box"></div>
                            <div class="chat-input-bar">
                                <input id="admin-message-input" type="text" placeholder="Type a message...">
                                <button id="admin-send-btn"><i class="fa fa-paper-plane"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chatListContainer = document.getElementById('chat-list-container');
    const emptyState = document.getElementById('empty-chat-state');
    const activeChat = document.getElementById('active-chat-content');
    const chatHeader = document.getElementById('chat-with-username');
    const messagesBox = document.getElementById('chat-messages-box');
    const messageInput = document.getElementById('admin-message-input');
    const sendBtn = document.getElementById('admin-send-btn');

    let currentUsername = null;
    const adminName = 'Admin';
    const BASE_URL = "<?= BASE_URL; ?>";

    /* ==============================
       RENDER PESAN (BUBBLE)
    ============================== */
    function appendMessage(msg) {
        const sentByAdmin = msg.sender === 'Admin';

        const timestamp = msg.timestamp 
            ? new Date(msg.timestamp).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})
            : new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});

        const bubble = `
            <div class="chat-bubble ${sentByAdmin ? 'bubble-admin' : 'bubble-user'}">
                <p>${msg.message}</p>
                <span>${timestamp}</span>
            </div>
        `;

        messagesBox.insertAdjacentHTML('beforeend', bubble);

        setTimeout(() => {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }, 50);
    }

    /* ==============================
       LOAD HISTORY PESAN
    ============================== */
    async function loadMessages(username) {
        // if (isLoadingMessages) return;  
        // isLoadingMessages = true;
        currentUsername = username;
        emptyState.classList.add('d-none');
        activeChat.classList.remove('d-none');
        chatHeader.innerText = username;

        // Kunci input dulu untuk menghindari race-condition
        messageInput.disabled = true;
        sendBtn.disabled = true;
        messagesBox.innerHTML = `
            <p style="text-align: center; color: #888; margin-top: 20px;">
                Memuat percakapan...
            </p>
        `;
        try {
            const response = await fetch(
                `${BASE_URL}admin/chat/getMessages?username=${encodeURIComponent(username)}`
            );
            const messages = await response.json();

            messagesBox.innerHTML = '';

            if (Array.isArray(messages) && messages.length > 0) {
                messages.forEach(msg => appendMessage(msg));
            } else {
                messagesBox.innerHTML = `
                    <p style="text-align:center; color:#888; margin-top:20px;">
                        Belum ada pesan.
                    </p>`;
            }
            // setelah load pesan, input diaktifkan
            messageInput.disabled = false;
            sendBtn.disabled = false;
            messageInput.focus();
        } catch (error) {
            console.error("Gagal load messages:", error);
            messagesBox.innerHTML = `
                <p style='text-align:center; color:red;'>Gagal memuat percakapan.</p>`;
        }
        // isLoadingMessages = false; 
    }

    /* ==============================
       UPDATE DAFTAR CHAT
    ============================== */
    function updateChatList(data) {
        const userInList = (data.sender === adminName) ? data.recipient : data.sender;
        if (!userInList) return;

        let existingItem = document.querySelector(`.ac-item[data-username="${userInList}"]`);

        if (existingItem) {
            const msgRow = existingItem.querySelector('.ac-msg');
            if (msgRow) msgRow.textContent = data.message.substring(0, 30) + "...";
            chatListContainer.prepend(existingItem);
        }
    }

    /* ==============================
       WEBSOCKET HANDLING
    ============================== */
    const conn = new WebSocket('ws://localhost:8080');

    conn.onopen = () => {
        console.log("Admin WebSocket connected");
        conn.send(JSON.stringify({ type: 'init', role: 'admin', username: adminName }));
    };

    conn.onmessage = (e) => {
        const data = JSON.parse(e.data);

        if (data.type !== 'chat') return;

        // Jangan load ulang pesan jika admin sendiri yang mengirim
        if (data.sender === adminName) {
            appendMessage(data);
            return;
        }

        // Jika pesan untuk user yang sedang dibuka → tampilkan
        if (data.sender === currentUsername || data.recipient === currentUsername) {
            appendMessage(data);
        }

        // Update daftar chat kiri
        updateChatList(data);

        // Aktifkan input bar lagi
        messageInput.disabled = false;
        sendBtn.disabled = false;
    };

    /* ==============================
       KIRIM PESAN KE WEBSOCKET + DATABASE
    ============================== */
    async function sendMessage() {
        const message = messageInput.value.trim();
        if (!message || !currentUsername) return;

        const payload = {
            sender: adminName,
            recipient: currentUsername,
            message: message,
            timestamp: new Date().toISOString()
        };

        // simpan database
        fetch(`${BASE_URL}admin/chat/saveMessage`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });

        // kirim websocket
        conn.send(JSON.stringify({
            type: 'chat',
            sender: adminName,
            recipient: currentUsername,
            message: message,
            timestamp: payload.timestamp
        }));

        appendMessage(payload);
        messageInput.value = "";
    }

    /* ==============================
       EVENT LISTENERS
    ============================== */
    function addEventListenersToChatItems() {
        document.querySelectorAll('.ac-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelectorAll('.ac-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                loadMessages(this.dataset.username);
            });
        });
    }

    addEventListenersToChatItems();

    sendBtn.addEventListener('click', sendMessage);
    messageInput.addEventListener('keypress', (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            sendMessage();
        }
    });

    /* ==============================
       SELECT2 SEARCH USER
    ============================== */
    $('#chat-search-select').select2({
        placeholder: "Search user...",
        width: '100%',
        ajax: {
            url: "<?= BASE_URL ?>admin/chat/searchUsers",
            dataType: "json",
            data: params => ({
                term: params.term || ''
            }),
            processResults: data => ({
                results: data.map(u => ({
                    id: u.username,          // tetap nim (buat chat / primary key)
                    text: u.nama             // YANG DITAMPILKAN = NAMA
                    // kalau mau: text: `${u.nama} (${u.username})`
                }))
            })
        }
    });


    // ketika pilih user
    $('#chat-search-select').on('select2:select', function (e) {
        const username = e.params.data.id;   // id = nim / username yg dipakai di chat_history
        loadMessages(username);
    });

    $('#create-chat-btn').click(() => {
        $('#chat-search-select').select2('open');
    });

});
</script>
