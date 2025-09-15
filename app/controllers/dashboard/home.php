<?php

class Home extends Controller{
    private $breadcrum;

    public function __construct(){
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->breadcrum = $bread;
    }

    public function index(){
        $user_priv = 2;
        // var_dump($_SESSION);
        if ($user_priv == 1) {
            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('home/index');
            $this->view('_framework/footer');
        } else {
            $this->view('_user_framework/header');
            $this->view('_user_framework/navbar');
            $this->view('_user_framework/profilepop');
            $this->view('user/home'); 
            $this->view('_user_framework/footer');
        }
    }
} 