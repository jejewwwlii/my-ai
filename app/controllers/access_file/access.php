<?php

class Access {

    public function index(){
        $info = null;

        $path = '/';
        $segments = substr($_SERVER['PATH_INFO'], 1);
        $segments = rtrim($segments,'/');
        $segments = explode('/',$segments);
        unset($segments[0],$segments[1]);
        foreach ($segments as $key => $value) {
            if (next($segments) == null) {
                $info = pathinfo($value, PATHINFO_EXTENSION);
            }
            $path .= $value.'/';
        }
        $path = substr($path, 0, -1);

        if ($info == null) {
            echo 'file tidak ditemukan';
            die;
        }

        $dataMime = mime::mimeData([$info]);

        $mime = $dataMime[$info];

        $fileAuth = new fileAuth;
        $fileAuth->setMethod('SFTP', FILE_SERVER_IP, 22);
        $fileAuth->loginSFTP(FILE_SERVER_USERNAME, FILE_SERVER_PASSWORD);
        $file = $fileAuth->get_file_content($path);


        if (is_array($mime)) {
            foreach ($mime as $key => $value) {
                header("Content-Type: ".$value);
            }
        }else{
            header("Content-Type: ".$mime);
        }

        if (isset($_GET['rename'])) {
            header("Content-Disposition: inline; filename={$_GET['rename']}.{$info}");
        }        

        echo $file;
    }
}
