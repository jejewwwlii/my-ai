<?php

class presensi extends Controller {
    private $breadcrum;
    private $allowed;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->allowed = Controller::allowed_cached(NULL, MENU["presensi"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = $this->allowed;
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];
            
            $presensi_model = new presensi_model();
            $data['jenis_ibadah'] = $presensi_model->getAllJenisIbadah();


            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('admin/presensi', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Presensi' page", 'danger');
            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function getPresensi() {
        $allowed = $this->allowed;
        $presensi_model = new presensi_model();
        header('Content-Type: application/json');

        if ($allowed["read"]) {
            $kode_jenis_ibadah = $_POST['kode_jenis_ibadah'] ?? null;
            if (empty($kode_jenis_ibadah)) {
                echo json_encode(['data' => []]);
                return;
            }
            $cond = [
                'pd.kode_jenis_ibadah' => $kode_jenis_ibadah,
            ];
            $cond['p.is_approved'] = 0;

            $data = $presensi_model->getPresensiFiltered($cond);
            
            echo json_encode(['data' => $data ? $data : []]);
        }    
    }

    public function approve() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();
        
        $id_presensi = $_POST['id_presensi'] ?? null;
        if (!$id_presensi) {
            echo json_encode(['status' => false, 'msg' => 'ID Presensi tidak ditemukan.']);
            return;
        }

        $data_update = ['is_approved' => 1]; 
        $result = $presensi_model->updatePresensi($data_update, $id_presensi);

        if ($result) {
            echo json_encode(['status' => true, 'msg' => 'Presensi berhasil disetujui.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Gagal menyetujui presensi.']);
        }
    }

    public function reject() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();
        
        $id_presensi = $_POST['id_presensi'] ?? null;
        if (!$id_presensi) {
            echo json_encode(['status' => false, 'msg' => 'ID Presensi tidak ditemukan.']);
            return;
        }
        $data_update = ['is_approved' => 2]; 
        $result = $presensi_model->updatePresensi($data_update, $id_presensi);

        if ($result) {
            echo json_encode(['status' => true, 'msg' => 'Presensi berhasil ditolak.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Gagal menolak presensi.']);
        }
    }

}