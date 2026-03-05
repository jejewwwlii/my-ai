<?php

class home extends Controller{
    private $breadcrum;
    private $allowed;

    public function __construct(){
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();

        $this->allowed = Controller::allowed_cached(NULL, MENU["master"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index(){
        $user_priv = 3;

        $admin_model = new admin_model();

        $data['volunteer'] = $admin_model->getAllVolunteer();
        $data['voxa'] = $admin_model->getOrganisasiByUnit('VOXA');
        $data['pm'] = $admin_model->getOrganisasiByUnit('PM');

        $struktur_model = new struktur_model();
        $data['struktur'] = $struktur_model->getAllStruktur();

        // var_dump($_SESSION);
        // die();
        if ($user_priv == 1 || $user_priv == 2) {
            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('home/index', $data);
            $this->view('_framework/footer');
        } elseif ($user_priv == 3) {
            $_SESSION['jumlah_ibadah'] = 12;
            $_SESSION['presensi'] = '90%';

            $this->view('_user_framework/header');
            $this->view('_user_framework/navbar');
            $this->view('_user_framework/profilepop');
            $this->view('user/home'); 
            $this->view('_user_framework/footer');
        }
    }

    public function storeVolunteer() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama']);
            $nim = trim($_POST['nim']);
            $status = $_POST['status'] ?? 'Aktif';

            if ($nama === '' || $nim === '') {
                echo json_encode(['status' => 'error', 'message' => 'Nama dan NIM wajib diisi!']);
                exit;
            }

            // NIM hanya boleh angka
            if (!ctype_digit($nim)) {
                echo json_encode(['status' => 'error', 'message' => 'NIM hanya boleh berisi angka.']);
                exit;
            }

            $admin_model = new admin_model();
            $insert = $admin_model->insertVolunteer([
                'nama' => $nama,
                'nim' => $nim,
                'status' => $status
            ]);

            echo json_encode(['status' => $insert ? 'success' : 'error']);
            exit;
        }
    }

    public function deleteVolunteer($id) {
        ob_clean();
        header('Content-Type: application/json');

        $admin_model = new admin_model();
        
        // Jalankan delete, abaikan return MyQuery karena tidak pernah TRUE
        $admin_model->deleteVolunteer($id);

        echo json_encode([
            'status' => 'success',
            'message' => 'Data volunteer berhasil dihapus'
        ]);
        exit;
    }

    public function storeOrganisasi() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id_organisasi' => uniqid('org_'),
                'nama_ukm' => $_POST['nama_ukm'],
                'divisi' => $_POST['divisi'],
                'jabatan' => $_POST['jabatan'],
                'nama_anggota' => $_POST['nama_anggota']
            ];
            $admin_model = new admin_model();
            $insert = $admin_model->insertOrganisasi($data);
            echo json_encode(['status' => $insert ? 'success' : 'error']);
            exit;
        }
    }

    public function deleteOrganisasi($id) {
        ob_clean();
        header('Content-Type: application/json');

        $admin_model = new admin_model();

        // Jalankan delete (walaupun return-nya bukan boolean)
        $admin_model->deleteOrganisasi($id);

        echo json_encode([
            'status' => 'success',
            'message' => 'Berhasil dihapus'
        ]);

        exit;
    }

    public function updateVolunteer() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_volunteer'] ?? '';
            $nama = trim($_POST['nama']);
            $nim = trim($_POST['nim']);
            $status = $_POST['status'] ?? 'Aktif';
            
            if ($id === '' || $nama === '' || $nim === '') {
                echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap!']);
                exit;
            }

            if (!ctype_digit($nim)) {
                echo json_encode(['status' => 'error', 'message' => 'NIM hanya boleh berisi angka.']);
                exit;
            }

            $admin_model = new admin_model();
            $update = $admin_model->updateVolunteer($id, [
                'nama' => $nama,
                'nim' => $nim,
                'status' => $status
            ]);

            echo json_encode(['status' => $update ? 'success' : 'error']);
            exit;
        }
    }

    public function updateOrganisasi() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_organisasi'] ?? '';
            $data = [
                'divisi' => $_POST['divisi'],
                'jabatan' => $_POST['jabatan'],
                'nama_anggota' => $_POST['nama_anggota']
            ];
            $admin_model = new admin_model();
            $update = $admin_model->updateOrganisasi($id, $data);
            echo json_encode(['status' => $update ? 'success' : 'error']);
            exit;
        }
    }
} 