<?php

class About extends Controller {
    public function index() {

        // load model
        $struktur_model = new struktur_model();
        $data['struktur'] = $struktur_model->getAllStruktur();

        // load views
        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/about', $data);  
        $this->view('_user_framework/footer');
    }
}


?>