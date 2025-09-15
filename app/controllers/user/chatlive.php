<?php

class chatlive extends Controller {
    public function index() {   

        $data['username'] = $_SESSION['full_name'] ?? 'Guest';
        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/chatlive', $data);
        $this->view('_user_framework/footer');

    }

    public function getHistory() {
        if (isset($_SESSION['full_name'])) {
            $chatModel = new \chat_model();
            $messages = $chatModel->getMessagesByUsername($_SESSION['full_name']);
            echo json_encode($messages);
        } else {
            echo json_encode([]);
        }
    }
}

?>