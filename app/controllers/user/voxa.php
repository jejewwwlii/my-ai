<?php

class voxa extends Controller {
    public function index() {
        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/voxa');
        $this->view('_user_framework/footer');

    }
}

?>