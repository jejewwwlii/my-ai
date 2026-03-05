<?php

use \Firebase\JWT\JWT;
class App {
    protected $folder = 'dashboard';
    protected $controller = 'home';
    protected $method = 'index';
    protected $params = [];

    public function __construct(){
        $url = $this->parseURL();

        // echo "<pre>";
        // print_r($url);
        // die();

        // //Check TOKEN ACCESS

        // $token = $this->checkJWT();
        // if ($token['expired'] < time()) {
        //     print "<h1>Maaf Token Anda Telah Habis Silahkan Masuk Ulang</h1>";
        //     die();
        // }

        //folder
        if (isset($url[0])) {
            if (is_dir('../app/controllers/'.$url[0])) {
                // kalau memang dia folder valid
                $this->folder = $url[0];
                unset($url[0]);
            } else {
                // cek apakah file controller-nya ada di folder admin
                $possibleAdmin = '../app/controllers/admin/' . $url[0] . '.php';
                if (file_exists($possibleAdmin)) {
                    $this->folder = 'admin';
                    $this->controller = $url[0];
                    unset($url[0]);
                } else {
                    Controller::Err404();
                }
            }
        }

        //file
        if (isset($url[1])) {
            $match = false;
            $dir = '../app/controllers/';
            $fileArray = glob($dir.$this->folder.'/*.php', GLOB_NOSORT);
            foreach ($fileArray as $key => $value) {
                $comparedValue = strtolower($dir.$this->folder.'/'.$url[1].'.php');
                if(strtolower($value) == $comparedValue){
                    $controllerRequested = explode('/', $value);
                    $controllerRequested = str_replace('.php', '', end($controllerRequested));
                    $this->controller = $controllerRequested;
                    unset($url[1]);
                    $match = true; 
                break;
                }
            }
            if(!$match){
                Controller::Err404();
            }
        }

        $controllerPath = '../app/controllers/'.$this->folder.'/'.$this->controller.'.php';
        if (!file_exists($controllerPath)) {
            Controller::Err404();
        }
        require $controllerPath;
        $this->controller = new $this->controller;
        // require '../app/controllers/'.$this->folder.'/'.$this->controller.'.php';
        // $this->controller = new $this->controller;


        //method
        if (isset($url[2])) {
            if (method_exists($this->controller, $url[2])) {
                $this->method = $url[2];
                unset($url[2]);
            }
        }

        //params
        if (!empty($url)) {
            $this->params = array_values($url);
        }

        call_user_func_array([$this->controller,$this->method], $this->params);
    }

    public function showClass(){
        echo $this->controller;
    }
    
    // public function parseURL(){
    //     if (isset($_SERVER['PATH_INFO'])) {
    //         $url = substr($_SERVER['PATH_INFO'], 1);
    //         $url = rtrim($url,'/');
    //         $url = filter_var($url, FILTER_SANITIZE_URL);
    //         $url = explode('/',$url);
    //         return $url;
    //     }
    // }

    public function parseURL(){

        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }

        return [];
    }

    public function checkJWT(){
        try {
            $file = 'file:\\'.getenv('SSH').'\public.pem';
            $certificate = file_get_contents(getenv('SSH').'/public.pem');
            $publicKey = openssl_pkey_get_public($certificate);

            $decoded = JWT::decode($_COOKIE['tokenAccess'], $publicKey, array('RS256'));
            $decoded_array = (array) $decoded;

            return $decoded_array;
        } catch (\Throwable $th) {
            print "<h1>ANDA DITOLAK UNTUK MASUK KE SINI <(^_^)></h1>"; 
            die();
        }
    }
}
