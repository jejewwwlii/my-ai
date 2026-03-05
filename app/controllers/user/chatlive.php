<?php

class chatlive extends Controller {
    public function index() {   

        $data['username'] = $_SESSION['full_name'] ?? 'Guest';
        $data['is_online'] = $this->isOfficeHours();
        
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

     private function isOfficeHours() {
        date_default_timezone_set('Asia/Jakarta');

        $dayOfWeek = (int)date('N');
        $hour = (int)date('G');
        $today = date('Y-m-d');

        // cek libur nasional / libur kampus
        $model = new \chat_model();
        if ($model->isHoliday($today)) {
            return false;
        }

        // weekend
        if ($dayOfWeek == 6 || $dayOfWeek == 7) return false;

        // office hour: 09.00 - 17.00
        return ($hour >= 9 && $hour < 17);
    }

}

?>