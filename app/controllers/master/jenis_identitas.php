<?php

class jenis_identitas extends Controller {
    private $breadcrum;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);
        
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('master/jenis_identitas', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function jenisIdentitas() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);

        $data = array();
        if($allowed['read']) {
            $master_model = new master_model;
            $data = $master_model->getAllJenisIdentitas();

            $i = 1;
            foreach ($data as $key => $value) {
                $data[$key]['number'] = $i;
                $i++;
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        $result = [
            'data' => $data
        ];

        echo json_encode($result);        
    }

    public function singleJenisIdentitas() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);

        $data = array();
        if($allowed['read']) {
            $master_model = new master_model;
            $data = $master_model->getSingleJenisIdentitas($_POST['kode_jenis_identitas']);
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        echo json_encode($data);
    }

    public function storeNewData() {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);
        
        if($allowed['insert']) {
            $crud_model = new crud_model;

            $arr_post['kd_jenis_identitas'] = 'ji-'.uniqid();
            $arr_post['jenis_identitas'] = $_POST['jenis_identitas'];
            $arr_post['status'] = 1;
            $arr_port['createdBy'] = $_SESSION['UkridaID'];
            $arr_post['createdOn'] = date("Y-m-d G:i:s");
            
            if ($crud_model->insert('master_jenis_identitas', $arr_post)) {
                Flasher::setFlash('<strong>Berhasil</strong> menambahkan jenis identitas baru', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> menambahkan jenis identitas baru', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/jenis_identitas");
        exit();
    }

    public function updateData($kd_jenis_identitas) {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);

        if($allowed['update']) {
            $crud_model = new crud_model;
            
            $arr_post['jenis_identitas'] = $_POST['jenis_identitas'];
            $arr_post['status'] = 1;
            $arr_port['updatedBy'] = $_SESSION['UkridaID'];
            $arr_post['updatedOn'] = date("Y-m-d G:i:s");

            $where = 'kd_jenis_identitas = "'.$kd_jenis_identitas.'"';
            if ($crud_model->update('master_jenis_identitas', $arr_post, $where)) {
                Flasher::setFlash('<strong>Berhasil</strong> mengubah jenis identitas', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> mengubah jenis identitas', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/jenis_identitas");
        exit();
    }

    public function deleteData($kd_jenis_identitas) {
        $allowed = Controller::allowed_cached(MENU["master"]["id"], MENU["master"]["child"]["jenis_identitas"]);

        if($allowed['delete']) {
            $crud_model = new crud_model;
            
            $arr_post['status'] = 0;
            $arr_port['updatedBy'] = $_SESSION['UkridaID'];
            $arr_post['updatedOn'] = date("Y-m-d G:i:s");

            $where = 'kd_jenis_identitas = "'.$kd_jenis_identitas.'"';
            if ($crud_model->update('master_jenis_identitas', $arr_post, $where)) {
                Flasher::setFlash('<strong>Berhasil</strong> menghapus jenis Identitas', 'success');
            } else {
                Flasher::setFlash('<strong>Gagal</strong> menghapus jenis Identitas', 'danger');
            }
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Jenis Identitas' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }

        header("Location: ".BASE_URL."master/jenis_identitas");
        exit();
    }

}
?>