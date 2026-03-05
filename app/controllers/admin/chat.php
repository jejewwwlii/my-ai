<?php

class chat extends Controller {
    private $breadcrum;
    private $allowed;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->allowed= Controller::allowed_cached(NULL, MENU["chat"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = $this->allowed;
        if($allowed["read"]) {
            $chatModel = new chat_model();
            $data["chat_list"] = $chatModel->getChatList();
            $data["total_messages"] = $chatModel->getTotalMessages();
            $data["unread_messages"] = $chatModel->getUnreadMessages();
            $data["allowed"] = $allowed;

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('admin/chat', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("Sorry, access denied", 'danger');
            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function getMessages() {
        $username = $_GET['username'] ?? null;

        if (!$username) {
            http_response_code(400);
            echo json_encode(['error' => 'Parameter username wajib ada.']);
            return;
        }

        error_log("=== DEBUG username: $username ===");

        try {
            $chatModel = new chat_model();
            $chatModel->markMessagesAsRead($username, 'Admin');
            $messages = $chatModel->getMessagesByUsername($username, 'Admin');

            header('Content-Type: application/json');
            echo json_encode($messages);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Terjadi kesalahan pada server: ' . $e->getMessage()]);
        }
    }

    public function saveMessage() {
        $data = json_decode(file_get_contents("php://input"), true);
        $model = new chat_model();
        $model->insertMessage($data['sender'], $data['recipient'], $data['message']);
    }

    public function searchUsers(){
        $term = $_GET['term'] ?? '';

        $chatModel = new chat_model();
        $rows = $chatModel->searchMahasiswaFromPresensi($term);

        header('Content-Type: application/json');
        echo json_encode($rows);
    }
 

}  