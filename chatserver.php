<?php
require 'vendor/autoload.php';
require_once 'app/config/config.php';
require_once 'app/core/Database.php';
require_once 'app/models/chat_model.php';
require_once 'app/core/MyQuery.php';
require_once 'helpers/timehelper.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;


class ChatServer implements MessageComponentInterface {

    protected $clients = [];

    public function onOpen(ConnectionInterface $conn) {
        $this->clients[$conn->resourceId] = $conn;
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);

        if (!is_array($data) || !isset($data['username'], $data['message'])) {
            echo "⚠️ Invalid message received: $msg\n";
            return;
        }

        $chatModel = new chat_model();

        $sender = isWorkingHours() ? 'admin' : 'bot';

        // Save message to DB
        $chatModel->saveMessage([
            'sender' => $sender,
            'username' => $data['username'],
            'message' => $data['message'],
            'timestamp' => date('Y-m-d H:i:s')
        ]);

        // Broadcast to all clients
        foreach ($this->clients as $client) {
            $client->send(json_encode([
                'username' => $data['username'],
                'message' => $data['message'],
                'sender' => $sender,
                'timestamp' => date('H:i')
            ]));
        }

        // Optional Bot Response
        if ($sender === 'bot') {
            $botReply = "Halo! Ini adalah balasan otomatis. Admin akan menjawab di jam kerja.";
            sleep(1); // simulate typing
            $chatModel->saveMessage([
                'sender' => 'bot',
                'username' => $data['username'],
                'message' => $botReply,
                'timestamp' => date('Y-m-d H:i:s')
            ]);

            $from->send(json_encode([
                'username' => $data['username'],
                'message' => $botReply,
                'sender' => 'bot',
                'timestamp' => date('H:i')
            ]));
        }
    }

    public function onClose(ConnectionInterface $conn) {
        unset($this->clients[$conn->resourceId]);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $conn->close();
    }
}

$server = IoServer::factory(new ChatServer(), 8080);
echo "WebSocket server running at ws://localhost:8080\n";
$server->run();
