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
        if($allowed["read"]) {
            $id_jadwal = $_POST['id_jadwal'] ?? null;
            if (!$id_jadwal) {
                echo json_encode(['status' => false, 'msg' => 'ID tidak ditemukan.']);
                return;
            }

            $cond = ['id_jadwal' => $id_jadwal];
            $data = $jadwal_model->getAllJadwal($cond, null, false);
            if ($data && count($data) > 0) {
                echo json_encode(['status' => true, 'data' => $data[0]]);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Data tidak ditemukan.']);
            }
        }
    }

    public function storeNewData(){
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();

        if($allowed["insert"]) {
            $uploadDir = __DIR__ . '/../../../public/uploads/poster/'; 
            
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $posterName = null;
            $posterLama = $_POST['poster_lama'] ?? null;

            if (isset($_FILES['poster']) && $_FILES['poster']['error'] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES['poster']['error'] !== UPLOAD_ERR_OK) {
                    echo json_encode(['status' => false, 'msg' => 'Upload error, coba lagi.']);
                    return;
                }

                $fileTmp   = $_FILES['poster']['tmp_name'];
                $fileName  = $_FILES['poster']['name'];
                $fileSize  = $_FILES['poster']['size'];
                $fileExt   = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExt = ['jpg', 'jpeg', 'png'];

                // maksimal 2MB
                if ($fileSize > 2 * 1024 * 1024) {
                    echo json_encode(['status' => false, 'msg' => 'Ukuran poster maksimal 2MB.']);
                    return;
                }

                if (!in_array($fileExt, $allowedExt)) {
                    echo json_encode(['status' => false, 'msg' => 'Format poster harus JPG, JPEG, atau PNG.']);
                    return;
                }

                $posterName = 'poster_' . uniqid() . '.' . $fileExt;

                if (!move_uploaded_file($fileTmp, $uploadDir . $posterName)) {
                    echo json_encode(['status' => false, 'msg' => 'Gagal menyimpan file poster.']);
                    return;
                }
            }

            // lanjut proses insert / update
            if(!empty($_POST['id_jadwal'])){
                $data = [
                    'title'=> $_POST['title'],
                    'kode_jenis_ibadah'=> $_POST['kode_jenis_ibadah'],
                    'description'=> $_POST['description'],
                    'date'=> $_POST['date'],
                ];
                if ($posterName) {
                    $data['poster'] = $posterName;

                    // hapus file lama
                    if ($posterLama) {
                        $oldPath = $uploadDir . $posterLama;
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                }
                $update = $jadwal_model->updateJadwal($data, $_POST['id_jadwal']);
                echo json_encode(["status" => $update ? true : false]);
            } else {
                $data = [
                    'id_jadwal' => uniqid("jadwal_"),
                    'title'=> $_POST['title'],
                    'kode_jenis_ibadah'=> $_POST['kode_jenis_ibadah'],
                    'description'=> $_POST['description'],
                    'date'=> $_POST['date'],
                    'poster'=> $posterName, 
                    'status'=>1,
                ];
                $insert = $jadwal_model->tambahJadwal($data);
                echo json_encode(["status" => $insert ? true : false]);
            }
        }
    }

    public function deleteJadwal(){
        $allowed = $this->allowed;
        $jadwal_model = new jadwal_model();

        if ($allowed["delete"]) {
            $id = $_POST['id'] ?? null;
            if (!$id) {
                echo json_encode([
                    "status" => false,
                    "msg"    => "ID tidak ditemukan"
                ]);
                return;
            }

            // 1. Ambil row untuk tahu nama file poster
            $row = $jadwal_model->getJadwalById($id);
            if ($row && count($row) > 0) {
                $poster = $row[0]['poster'] ?? null;

                if ($poster) {
                    $uploadDir  = __DIR__ . '/../../../public/uploads/poster/';
                    $posterPath = $uploadDir . $poster;

                    if (file_exists($posterPath)) {
                        @unlink($posterPath);
                    }
                }
            }

            // 2. Hapus row dari database (pakai kolom id)
            $jadwal_model->deleteJadwal($id);

            echo json_encode([
                "status" => true,
                "msg"    => "berhasil"
            ]);
        }
    }

    public function getJenisIbadah() {
        $db = new MyQuery();
        $sql = "SELECT kode_jenis_ibadah, nama_jenis_ibadah FROM master_jenis_ibadah WHERE status = 1";
        $jenis = $db->runDirectQuery($sql);

        echo json_encode(['status' => true, 'data' => $jenis]);
    }

}

?>