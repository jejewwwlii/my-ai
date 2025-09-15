<?php

class Home extends Controller {
    public function index() {
        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/home');
        $this->view('_user_framework/footer');
    }
}

?>