<?php

class formpresensi extends Controller {

    public function index() {
        if (session_status() == PHP_SESSION_NONE) session_start();

        $presensi_model = new presensi_model();

        $currentEvent = $presensi_model->getEventAktif();

        $nama = $_SESSION['full_name'] ?? '';
        $nim  = $_SESSION['UkridaID'] ?? '';

        $data = [
            'currentEvent' => $currentEvent,
            'nama'         => $nama,
            'nim'          => $nim,
        ];

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop', $data);
        $this->view('user/formpresensi', $data);
        $this->view('_user_framework/footer');
    }

    public function storeNewData() {
        header('Content-Type: application/json');

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $presensi_model = new presensi_model();

        // 1. Validasi session
        if (!isset($_SESSION['UkridaID']) || !isset($_SESSION['full_name'])) {
            echo json_encode([
                "status"  => false,
                "message" => "Session pengguna tidak ditemukan. Silakan login ulang."
            ]);
            exit;
        }

        $nim  = $_SESSION['UkridaID'];
        $nama = $_SESSION['full_name'];

        // 2. AMBIL ULANG EVENT AKTIF DARI DB, BUKAN DARI POST
        $currentEvent = $presensi_model->getEventAktif();

        if (!$currentEvent || !isset($currentEvent['kode_jenis_ibadah'])) {
            echo json_encode([
                "status"  => false,
                "message" => "Jadwal ibadah tidak ditemukan atau tidak aktif."
            ]);
            exit;
        }

        // kode ibadah langsung dari jadwal aktif
        $kodeIbadah = $currentEvent['kode_jenis_ibadah'];

        // 3. Validasi & upload foto
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
            echo json_encode([
                "status"  => false,
                "message" => "Foto wajib diupload."
            ]);
            exit;
        }

        $foto     = $_FILES['foto'];
        $namaFile = $foto['name'];
        $tmpName  = $foto['tmp_name'];
        $error    = $foto['error'];

        if ($error !== UPLOAD_ERR_OK) {
            echo json_encode([
                "status"  => false,
                "message" => "Upload foto gagal."
            ]);
            exit;
        }

        $ext         = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed_ext)) {
            echo json_encode([
                "status"  => false,
                "message" => "Format foto tidak didukung. Gunakan JPG / PNG / GIF."
            ]);
            exit;
        }

        $newFileName = 'foto_' . uniqid() . '.' . $ext;
        $uploadDir   = __DIR__ . '/../../../public/uploads';
        $targetPath  = $uploadDir . '/' . $newFileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (!is_writable($uploadDir)) {
            echo json_encode([
                "status"  => false,
                "message" => "Folder upload tidak memiliki izin tulis."
            ]);
            exit;
        }

        if (!move_uploaded_file($tmpName, $targetPath)) {
            echo json_encode([
                "status"  => false,
                "message" => "Gagal mengupload foto ke server."
            ]);
            exit;
        }

        // 4. Insert ke presensi
        $id_presensi = uniqid("presensi_");

        $dataPresensi = [
            'id_presensi'     => $id_presensi,
            'nama'            => htmlspecialchars($nama),
            'nim'             => htmlspecialchars($nim),
            'foto'            => $newFileName,
            'id_prodi'        => null,
            'status'          => 1,
            'is_approved'     => 0,
            'created_by'      => 'user',
            'created_on'      => date('Y-m-d H:i:s'),
            'updated_by'      => null,
            'updated_on'      => null,
            'import_batch'    => null,
            'import_filename' => null
        ];

        $insertPresensi = $presensi_model->tambahPresensi($dataPresensi);

        if (!$insertPresensi) {
            echo json_encode([
                "status"  => false,
                "message" => "Gagal menyimpan data presensi."
            ]);
            exit;
        }

        // 5. Insert ke presensi_detail
        $detailData = [
            'id_presensi_detail' => uniqid("detail_"),
            'id_presensi'        => $id_presensi,
            'kode_jenis_ibadah'  => $kodeIbadah,
            'status'             => 1,
            'created_on'         => date('Y-m-d H:i:s'),
            'created_by'         => 'user',
            'updated_on'         => null,
            'import_batch'       => null,
            'import_filename'    => null
        ];

        $insertDetail = $presensi_model->insertPresensiDetail($detailData);

        if (!$insertDetail) {
            echo json_encode([
                "status"  => false,
                "message" => "Gagal menyimpan detail presensi."
            ]);
            exit;
        }

        echo json_encode([
            "status"  => true,
            "message" => "Presensi berhasil disimpan dan akan diproses oleh admin."
        ]);
        exit;
    }


}
