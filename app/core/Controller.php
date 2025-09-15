<?php

class Controller {

    public static function hidden($data = []){
        if (in_array($_SESSION['apps_priv'], $data)) {
            return true;
        }else{
            return false;
        }
    }

    /**
     * parent can use integer or use null
     * 
     * action list
     * 'insert' used for insert
     * 'delete' used for delete
     * 'update' used for update
     * 
     * action can fill with 
     */
    public static function allowed_cached($parent, int $group_id, $action = null, $redirect = false, $reffer = 'HTTP_REFERER'){
        if ($parent == null) {
            $data = (isset($_SESSION['cached_sidebar'][$group_id])) ? ['status' => true, 'data' => $_SESSION['cached_sidebar'][$group_id]] : ['status' => false, 'message' => 'Not Allowed To Access'];
        }else{
            $data = (isset($_SESSION['cached_sidebar'][$parent]['data'][$group_id])) ? ['status' => true, 'data' => $_SESSION['cached_sidebar'][$parent]['data'][$group_id]] : ['status' => false, 'message' => 'Not Allowed To Access'];
        }

        if ($data['status']) {
            switch ($action) {
                case 'insert':
                    $return = ($data['data']['allow_insert'] == 1) ? ['status' =>  true,'message' => ''] : ['status' =>  false,'message' => "You are not allowed to do this action"];
                    break;

                case 'delete':
                    $return = ($data['data']['allow_delete'] == 1) ? ['status' =>  true,'message' => ''] : ['status' =>  false,'message' => "You are not allowed to do this action"];
                    break;

                case 'update':
                    $return = ($data['data']['allow_update'] == 1) ? ['status' =>  true,'message' => ''] : ['status' =>  false,'message' => "You are not allowed to do this action"];
                    break;
                
                default:
                    $return = [
                        'status' => true,
                        'read' => true,
                        'insert' => (bool)$data['data']['allow_insert'],
                        'delete' => (bool)$data['data']['allow_delete'],
                        'update' => (bool)$data['data']['allow_update']
                    ];
                    break;
            }
        }else{
            $return = [
                'status' => false,
                'read' => false,
                'insert' => false,
                'delete' => false,
                'update' => false,
                'message' => $data['message']
            ];
        }
        if ($redirect) {
            if (!$return['status']) {
                Flasher::setFlash("<strong>Warning</strong> Anda tidak memiliki akses untuk melakukan ini", 'warning');
                if ($reffer == 'HTTP_REFERER') {
                    header("Location: ".$_SERVER['HTTP_REFERER']);
                    exit;
                }
                header("Location: ".BASE_URL.$reffer);
                exit;
            }
        }

        return $return;
    }


    public static function allowed($data = [], $direct ="", $redirect = true, $ajax = false){
        $allowed = false;
        foreach ($data as $key => $value) {
            if (in_array($value, $_SESSION['apps_priv'])) {
                $allowed = true;
            }
        }

        $text = 'Anda Tidak Memiliki Hak Ini';
        if (empty($_SESSION['apps_priv']) || !$allowed) {
            if($redirect){
                Flasher::setFlash('<strong>Warning</strong> '.$text, 'warning');
                header("Location: ".BASE_URL."$direct");
                exit;
            }else{
                if ($ajax) {
                    die();
                }
                $return['status'] = false;
                $return['msg'] = $text;
                return $return;
            }
        }else{
            if(!$redirect){
                $return['status'] = true;
                return $return;
            }
        }
    }

    private function getPriv(){
        $sidebar_model = new sidebar_model;
        if (isset($_SESSION['priv'])) {
            if ($_SESSION['priv'] == 1) {
                $user_priv = $sidebar_model->getPrivUser();
                foreach ($user_priv as $key => $value) {
                    if ($value['session'] != null) {
                        $_SESSION[$value['session']] = $value['khusus'];
                    }
                    $_SESSION['apps_priv'][] = $value['grup_user_id'];
                }
            }else{
                $user_priv[] = ['grup_user_id' => ROLE['default'], 'grup_user_name' => ROLE['NAME']];
                $_SESSION['apps_priv'][] = ROLE['default'];
            }
        }
        return $user_priv;
    }

    private function side(){
        $si = array();
        $data['priv'] = $this->getPriv();
        $sidebar_data = new sidebar_model;
        $group_code = implode(", ", $_SESSION['apps_priv']);
        $parent = $sidebar_data->sidebars("grup_menu_parent is null AND grup_user_id in ({$group_code})");
        foreach ($parent as $key => $value) {
            $si[$value['grup_menu_id']] = $value;
            $sel = 'grup_menu_parent = '.$value['grup_menu_id'];
            $anggota = $sidebar_data->sidebars("grup_menu_parent = '{$value['grup_menu_id']}' AND grup_user_id in ({$group_code})");
            foreach ($anggota as $key_anggota => $value_anggota) {
                $si[$value['grup_menu_id']]['data'][$value_anggota['grup_menu_id']] = $value_anggota;
            }
        }
        $_SESSION['cached_sidebar'] = $data['sidebar'] = $si;
        return $data;
    }

    public static function sidebar(){
        $data = (new static)->side();
        return $data;
    }
    
    public static function view($view, $data = []){
        extract($data);
        if (file_exists('../app/views/'.$view.'.php')) {
            require '../app/views/'.$view.'.php';
        }
    }

    public static function Err404(){
        require '../app/views/404G.php';
        die();
    }

    public function uniqrealid($prefix = '', $lenght = 13){
        if (function_exists("random_bytes")) {
            $bytes = random_bytes(ceil($lenght / 2));
        } elseif (function_exists("openssl_random_pseudo_bytes")) {
            $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
        } else {
            throw new Exception("no cryptographically secure random function available");
        }
        return $prefix.''.substr(bin2hex($bytes), 0, $lenght);
    }
}