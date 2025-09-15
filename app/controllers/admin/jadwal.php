<?php

class jadwal extends Controller {
    private $breadcrum;
    private $allowed;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->allowed= Controller::allowed_cached(NULL, MENU["jadwal"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = $this->allowed;
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('admin/jadwal', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function get_jadwal(){
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();
        if($allowed["read"]) {
            $cond = [
                'status' => 1,
            ];
            $data = $jadwal_model->getAllJadwal($cond, NULL, false);
            $result = [
                'data' => $data,
                'status' => 'success'
            ];
            echo json_encode($result);
        }
        // $cond = [
        //     "status" => 1,
        // ];
    }

    public function getSingleJadwal(){
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();
        if($allowed["insert"]) {
            $cond = [
                'id_jadwal' => $_POST['id_jadwal'],
            ];
            $data = $jadwal_model->getAllJadwal($cond);
            $result = [
                'data'=> $data,
                'status'=> 'success'
            ];
            echo json_encode($result);
        }
    }

    public function storeNewData(){
        // var_dump($_POST);
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();
        $jadwal_id = uniqid("jadwal_");
        if($allowed["insert"]) {
            if(!empty($_POST['id_jadwal'])){
                 $data = [
                    'title'=> $_POST['title'],
                    'description'=> $_POST['description'],
                    'date'=> $_POST['date'],
                ];
                $update = $jadwal_model->updateJadwal($data, $_POST['id_jadwal']);
                if($update){
                    $result = [
                        "status" => true,
                        "msg" => "berhasil"
                    ];
                }else{
                    $result = [
                        "status" => false,
                        "msg" => "gagal"
                    ];
                }
                echo json_encode($result);
            }else{
                $data = [
                    'id_jadwal' => uniqid("jadwal_"),
                    'title'=> $_POST['title'],
                    'description'=> $_POST['description'],
                    'date'=> $_POST['date'],
                    'status'=>1,
                ];
                $insert = $jadwal_model->tambahJadwal($data);
                if($insert){
                    $result = [
                        "status" => true,
                        "msg" => "berhasil"
                    ];
                } else {
                    $result = [
                        "status" => false,
                        "msg" => "gagal"
                    ];
                }
                echo json_encode($result);
            }
        }
    }

    public function deleteJadwal(){
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();
        // var_dump(($_POST));
        // die();
        if($allowed["delete"]) {
            $id_jadwal = $_POST['id_jadwal'];
            $data = [
                'status'=> 0,
            ];
            $delete = $jadwal_model->updateJadwal($data, $id_jadwal);
            if($delete){
                $result = [
                    "status" => true,
                    "msg" => "berhasil"
                ];
            } else {
                $result = [
                    "status" => false,
                    "msg" => "gagal"
                ];
            }
            echo json_encode($result);
        }
    }

}

?>