<?php

class normal_form extends Controller {
    private $breadcrum;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = Controller::allowed_cached(MENU["form"]["id"], MENU["form"]["child"]["normal_form"]);
        
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('form/normal_form', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Normal Form' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    // public function levelKerjasama() {
    //     $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["level_kerma"]);

    //     $data = array();
    //     if($allowed['read']) {
    //         $master_model = new master_model;
    //         $data = $master_model->getAllLevelKerjasama();

    //         $i = 1;
    //         foreach ($data as $key => $value) {
    //             $data[$key]['number'] = $i;
    //             $i++;
    //         }
    //     } else {
    //         Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Level Kerjasama' page", 'danger');

    //         header("Location: ".BASE_URL, true);
    //         exit();
    //     }

    //     $result = [
    //         'data' => $data
    //     ];

    //     echo json_encode($result);        
    // }

    // public function singleLevelKerjasama() {
    //     $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["level_kerma"]);

    //     $data = array();
    //     if($allowed['read']) {
    //         $master_model = new master_model;
    //         $data = $master_model->getSingleLevelKerjasama($_POST['kode_level_kerjasama']);
    //     } else {
    //         Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Level Kerjasama' page", 'danger');

    //         header("Location: ".BASE_URL, true);
    //         exit();
    //     }

    //     echo json_encode($data);
    // }

    // public function storeNewData() {
    //     $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["level_kerma"]);

    //     if($allowed['insert']) {
    //         $crud_model = new crud_model;

    //         $arr_post['kd_level_kerma'] = 'bker-'.uniqid();
    //         $arr_post['level_kerma'] = $_POST['level_kerjasama'];
    //         $arr_post['level_kerma_eng'] = $_POST['level_kerjasama_eng'];
    //         $arr_post['status'] = 1;
    //         $arr_port['createdBy'] = $_SESSION['UkridaID'];
    //         $arr_post['createdOn'] = date("Y-m-d G:i:s");

    //         if ($crud_model->insert('master_level_kerma', $arr_post)) {
    //             Flasher::setFlash('<strong>Berhasil</strong> menambahkan level kerjasama baru', 'success');
    //         } else {
    //             Flasher::setFlash('<strong>Gagal</strong> menambahkan level kerjasama baru', 'danger');
    //         }
    //     } else {
    //         Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Level Kerjasama' page", 'danger');

    //         header("Location: ".BASE_URL, true);
    //         exit();
    //     }

    //     header("Location: ".BASE_URL."master/level_kerma");
    //     exit();
    // }

    // public function updateData($kd_level_kerma) {
    //     $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["level_kerma"]);

    //     if($allowed['update']) {
    //         $crud_model = new crud_model;
            
    //         $arr_post['level_kerma'] = $_POST['level_kerjasama'];
    //         $arr_post['level_kerma_eng'] = $_POST['level_kerjasama_eng'];
    //         $arr_post['status'] = 1;
    //         $arr_port['updatedBy'] = $_SESSION['UkridaID'];
    //         $arr_post['updatedOn'] = date("Y-m-d G:i:s");

    //         $where = 'kd_level_kerma = "'.$kd_level_kerma.'"';
    //         if ($crud_model->update('master_level_kerma', $arr_post, $where)) {
    //             Flasher::setFlash('<strong>Berhasil</strong> mengubah level kerjasama', 'success');
    //         } else {
    //             Flasher::setFlash('<strong>Gagal</strong> mengubah level kerjasama', 'danger');
    //         }
    //     } else {
    //         Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Level Kerjasama' page", 'danger');

    //         header("Location: ".BASE_URL, true);
    //         exit();
    //     }

    //     header("Location: ".BASE_URL."master/level_kerma");
    //     exit();
    // }

    // public function deleteData($kd_level_kerma) {
    //     $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["level_kerma"]);

    //     if($allowed['delete']) {
    //         $crud_model = new crud_model;
            
    //         $arr_post['status'] = 0;
    //         $arr_port['updatedBy'] = $_SESSION['UkridaID'];
    //         $arr_post['updatedOn'] = date("Y-m-d G:i:s");

    //         $where = 'kd_level_kerma = "'.$kd_level_kerma.'"';
    //         if ($crud_model->update('master_level_kerma', $arr_post, $where)) {
    //             Flasher::setFlash('<strong>Berhasil</strong> menghapus level kerjasama', 'success');
    //         } else {
    //             Flasher::setFlash('<strong>Gagal</strong> menghapus level kerjasama', 'danger');
    //         }
    //     } else {
    //         Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Level Kerjasama' page", 'danger');

    //         header("Location: ".BASE_URL, true);
    //         exit();
    //     }

    //     header("Location: ".BASE_URL."master/level_kerma");
    //     exit();
    // }

}

?>