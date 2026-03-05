<?php
class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
         $this->load->database();
    }

    public function home() {
        $this->view('_user_framework/header');
        $this->view('user/home');
        $this->view('_user_framework/footer');
    }

    public function jadwal() {
        $this->view('_user_framework/header');
        $this->view('user/calendar');
        $this->view('_user_framework/footer');
    }

    public function chat() {
        $this->view('_user_framework/header');
        $this->view('user/chatlive');
        $this->view('_user_framework/footer');
    }

    public function about() {
        $this->view('_user_framework/header');
        $this->view('user/about');
        $this->view('_user_framework/footer');
    }

    public function profile() {
        $this->view('_user_framework/header');
        $this->view('user/profile');
        $this->view('_user_framework/footer');
    }

    public function jumlahibadah() {
        $this->view('_user_framework/header');
        $this->view('user/jumlahibadah');
        $this->view('_user_framework/footer');
    }

    public function presensi() {
        $this->view('_user_framework/header');
        $this->view('user/presensi');
        $this->view('_user_framework/footer');
    }

    public function voxa() {
        $this->view('_user_framework/header');
        $this->view('user/voxa');
        $this->view('_user_framework/footer');
    }

    public function pm() {
        $this->view('_user_framework/header');
        $this->view('user/pm');
        $this->view('_user_framework/footer');
    }

    public function retreat() {
        $this->view('_user_framework/header');
        $this->view('user/retreat');
        $this->view('_user_framework/footer');
    }

   
}
