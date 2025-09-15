<?php

class surat extends Controller {
    private $breadcrum;
    private $allowed;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->allowed= Controller::allowed_cached(NULL, MENU["surat"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = $this->allowed;
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $surat_model = new surat_model();
            $data["tahun_angkatan"] = $surat_model->getListTahunAngkatan();

            if (isset($_POST['search'])) {
                $tahun = $_POST['tahun'];
                $status = $_POST['status_ibadah'];
                $data['mahasiswa'] = $surat_model->getMahasiswaByStatusIbadah($tahun, $status);
            }

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('admin/surat', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("Maaf, kamu tidak punya akses ke halaman ini", 'danger');
            header("Location: ".BASE_URL);
            exit();
        }
    }


     public function get_surat() {
    header('Content-Type: application/json'); 
    $allowed = $this->allowed;
    $surat_model = new surat_model();

    if($allowed["read"]) {
        $tahun = $_POST['tahun'] ?? null;
        $status = $_POST['status_ibadah'] ?? null;

        $result = [];
        if ($tahun && $status) {
            $result = $surat_model->getMahasiswaByStatusIbadah($tahun, $status);
        }

        // DEBUG RESPONSE JSON
        echo json_encode([
            'post' => $_POST,
            'debug_result' => $result,
            'data' => $result
        ]);
    }
}


    public function getSingleSurat(){
        $allowed = $this->allowed;
        $surat_model = new surat_model();
        if($allowed["insert"]) {
            $cond = [
                'id_surat' => $_POST['id_surat'],
            ];
            $data = $surat_model->getAllSurat($cond);
            $result = [
                'data'=> $data,
                'status'=> 'success'
            ];
            echo json_encode($result);
        }
    }

    public function deleteSurat(){
        $allowed = $this->allowed;
        $surat_model = new surat_model();
        // var_dump(($_POST));
        // die();
        if($allowed["delete"]) {
            $id_surat = $_POST['id_surat'];
            $data = [
                'status'=> 0,
            ];
            $delete = $surat_model->updateSurat($data, $id_surat);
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

    public function storeNewData() {
    $allowed = $this->allowed;
    $surat_model = new surat_model();

    if ($allowed["insert"]) {
        $file_name = null;

        if (isset($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
            $target_dir = "uploads/surat/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $file_ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
            $filename = uniqid("surat_") . "." . $file_ext;
            $target_file = $target_dir . $filename;

            if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
                $file_name = $filename;
            }
        }

        if (!empty($_POST['id_surat'])) {
            // update data
            $data = [
                'nim' => $_POST['nim'],
                'nama' => $_POST['nama'],
                'prodi' => $_POST['prodi']
            ];
            if ($file_name) {
                $data['file_surat'] = $file_name;
            }

            $update = $surat_model->updateSurat($data, $_POST['id_surat']);
            echo json_encode([
                "status" => $update,
                "msg" => $update ? "Update berhasil" : "Gagal update"
            ]);
        } else {
            // insert baru
            $data = [
                'id_surat' => uniqid("surat_"),
                'nim' => $_POST['nim'],
                'nama' => $_POST['nama'],
                'prodi' => $_POST['prodi'],
                'file_surat' => $file_name,
                'status' => 1
            ];
            $insert = $surat_model->tambahSurat($data);
            echo json_encode([
                "status" => $insert,
                "msg" => $insert ? "Insert berhasil" : "Gagal insert"
            ]);
        }
    }
}

    public function test_generate_surat() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['UkridaID']) && isset($_SESSION['full_name'])) {
            $nim = $_SESSION['UkridaID'];
            $nama = $_SESSION['full_name'];

            echo "Mencoba generate surat untuk: <br>";
            echo "NIM: $nim <br>";
            echo "Nama: $nama <br><br>";

            $surat_model = new surat_model();
            
            $filename = $surat_model->generateSuratIbadah($nama, $nim);

            $file_url = BASE_URL . 'uploads/surat/' . $filename;
            echo "Sukses! File berhasil dibuat: <strong>$filename</strong><br>";
            echo "<a href='$file_url' target='_blank'>Klik di sini untuk melihat PDF</a>";
            
        } else {
            echo "Gagal! Data session tidak ditemukan.";
        }
    }

    // public function generate() {
    //     header('Content-Type: application/json');
        
    //     if (!isset($_POST['nim']) || !isset($_POST['nama'])) {
    //         echo json_encode(['status' => false, 'msg' => 'Data tidak lengkap.']);
    //         return;
    //     }

    //     $nim = $_POST['nim'];
    //     $nama = $_POST['nama'];

    //     // $nim = '412022025'; // Ganti dengan NIM yang valid dari data dummy Anda
    //     // $nama = 'Arnoldina Yansensia Ose Murtiningrum';

    //     // echo "Mencoba generate untuk NIM: $nim, Nama: $nama...<br>";
    //     // echo "=========================================<br>";

    //     $surat_model = new surat_model();
    //     $filename = $surat_model->generateSuratIbadah($nim, $nama);

    //     if ($filename) {
    //         echo json_encode([
    //             'status' => true, 
    //             'msg' => 'Surat berhasil dibuat!', 
    //             'file' => $filename
    //         ]);
    //     } else {
    //         echo json_encode(['status' => false, 'msg' => 'Gagal membuat surat.']);
    //     }

    //     // echo "<br>=========================================<br>";
    //     // echo "Proses selesai. Jika tidak ada pesan error di atas, cek folder 'public/uploads/surat'.";
    
    // }
    
    public function lihat_surat($nim) {
        $surat_model = new surat_model();

        $sql = "SELECT nm_pd AS nama 
                FROM mahasiswa m
                JOIN mahasiswa_pt mpt ON m.id_pd_ukrida = mpt.id_pd_ukrida";
        $cond = ['mpt.nipd' => $nim];

        $user_data = $surat_model->db2->runSelectQuery($sql, $cond, null, false);
       
        if ($user_data) {
            $surat_model->generateSuratIbadah($nim, $user_data[0]['nama'], 'I');
        } else {
            echo "Data mahasiswa tidak ditemukan.";
        }
    }

    public function terbitkan() {
        header('Content-Type: application/json');
        if (!isset($_POST['nim'])) {
            echo json_encode(['status' => false, 'msg' => 'NIM tidak ditemukan.']);
            return;
        }

        $surat_model = new surat_model();
        $nim = $_POST['nim'];
        $nama = $_POST['nama']; // Nama bisa dikirim dari JS

        $result = $surat_model->terbitkanSurat($nim, $nama);

        if ($result) {
            echo json_encode(['status' => true, 'msg' => 'Surat berhasil diterbitkan!']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Gagal menerbitkan surat.']);
        }
    }

}  