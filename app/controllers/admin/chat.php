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

    public function getMessages($username){
        $chatModel = new chat_model();
        $chatModel->markMessagesAsRead($username, 'Admin'); // Mark messages as read for the admin
        $messages = $chatModel->getMessagesByUsername($username, 'Admin');
        echo json_encode($messages);
    }
    

}  