<?php

class kota extends Controller {
    private $breadcrum;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);
        
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('master/kota', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function kota() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);

        $data = array();
        if($allowed['read']) {
            $master_model = new master_model;
            $data = $master_model->getAllKota();

            $i = 1;
            foreach ($data as $key => $value) {
                $data[$key]['number'] = $i;
                $i++;
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        $result = [
            'data' => $data
        ];

        echo json_encode($result);        
    }

    public function singleKota() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);

        $data = array();
        if($allowed['read']) {
            $master_model = new master_model;
            $data = $master_model->getSingleKota($_POST['kode_kota']);
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        echo json_encode($data);
    }

    public function storeNewData() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);
        
        if($allowed['insert']) {
            $crud_model = new crud_model;

            $arr_post['kd_kota'] = 'ji-'.uniqid();
            $arr_post['kota'] = $_POST['nama_kota'];
            $arr_post['status'] = 1;
            $arr_port['createdBy'] = $_SESSION['UkridaID'];
            $arr_post['createdOn'] = date("Y-m-d G:i:s");
            
            if ($crud_model->insert('master_kota', $arr_post)) {
                Flasher::setFlash('<strong>Berhasil</strong> menambahkan kota baru', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> menambahkan kota baru', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/kota");
        exit();
    }

    public function updateData($kd_kota) {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);

        if($allowed['update']) {
            $crud_model = new crud_model;
            
            $arr_post['kota'] = $_POST['nama_kota'];
            $arr_post['status'] = 1;
            $arr_port['updatedBy'] = $_SESSION['UkridaID'];
            $arr_post['updatedOn'] = date("Y-m-d G:i:s");

            $where = 'kd_kota = "'.$kd_kota.'"';
            if ($crud_model->update('master_kota', $arr_post, $where)) {
                Flasher::setFlash('<strong>Berhasil</strong> mengubah kota', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> mengubah kota', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/kota");
        exit();
    }

    public function deleteData($kd_kota) {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["kota"]);

        if($allowed['delete']) {
            $crud_model = new crud_model;
            
            $arr_post['status'] = 0;
            $arr_port['updatedBy'] = $_SESSION['UkridaID'];
            $arr_post['updatedOn'] = date("Y-m-d G:i:s");

            $where = 'kd_kota = "'.$kd_kota.'"';
            if ($crud_model->update('master_kota', $arr_post, $where)) {
                Flasher::setFlash('<strong>Berhasil</strong> menghapus kota', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> menghapus kota', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Kota' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/kota");
        exit();
    }

}
?>