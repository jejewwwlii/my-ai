<?php

class presensi extends Controller {

    public function index() {
        $presensi_model = new presensi_model();
        // $data['jenis_ibadah'] = $presensi_model->getAllJenisIbadah();

        $currentEvent = $presensi_model->getEventAktif();
        if ($currentEvent) {
            $data['currentEvent'] = [
                "title"    => $currentEvent['title'],
                "date"     => $currentEvent['date'],
                "time"     => $currentEvent['description'] ?? '-',
                "location" => $currentEvent['jenis_ibadah'] ?? '-',
                "poster"   => $currentEvent['poster'] ?? null
            ];
        } else {
            $data['currentEvent'] = [
                "title"    => "Tidak ada acara aktif",
                "date"     => "-",
                "time"     => "-",
                "location" => "-",
                "poster"   => null
            ];
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        $nim = $_SESSION['UkridaID'] ?? null;

        if ($nim) {
            $lastPresensi = $presensi_model->getLastPresensiByNim($nim);
            if ($lastPresensi) {
                $data['last_presensi'] = $lastPresensi[0];
                $_SESSION['presensi'] = $lastPresensi[0]['nama_jenis_ibadah'] . " (" . $lastPresensi[0]['tanggal_presensi'] . ")";
            } else {
                $_SESSION['presensi'] = "Belum pernah presensi";
            }
        } else {
            $_SESSION['presensi'] = "Belum login";
        }

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/presensi', $data);
        $this->view('_user_framework/footer');
    }

    public function verify() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) session_start();

            $kodeInput = trim($_POST['verificationCode'] ?? '');

            $presensi_model = new presensi_model();
            $kodeValid = $presensi_model->getDuaKodeTerakhir();

            if (!empty($kodeValid) && in_array($kodeInput, $kodeValid)) {
                $_SESSION['verified'] = true;
                echo json_encode([
                    'status' => 'success',
                    'redirect_url' => BASE_URL . "user/presensi/formpresensi"
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'DEBUG: Gagal verifikasi, lihat data di bawah.',
                    'input_yang_diterima_server' => $kodeInput,
                    'kode_valid_menurut_server' => $kodeValid
                ]);
            }
            exit();
        }
    }

    public function formPresensi() {
        $presensi_model = new presensi_model();
        $data['jenis_ibadah'] = $presensi_model->getAllJenisIbadah();
        $currentEvent = $presensi_model->getEventAktif();

        if ($currentEvent) {
            $data['currentEvent'] = [
                "title"    => $currentEvent['title'],
                "date"     => $currentEvent['date'],
                "time"     => $currentEvent['description'] ?? '-',
                "location" => $currentEvent['jenis_ibadah'] ?? '-',
                "poster"   => $currentEvent['poster'] ?? null
            ];
        } else {
            $data['currentEvent'] = [
                "title"    => "Tidak ada acara aktif",
                "date"     => "-",
                "time"     => "-",
                "location" => "-",
                "poster"   => null
            ];
        }

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/formpresensi', $data);
        $this->view('_user_framework/footer');
    }


    public function storeNewData() {
        header('Content-Type: application/json');

        $presensi_model = new presensi_model();

        // -------------------------------
        // VALIDASI INPUT
        // -------------------------------
        if (
            empty($_POST['nama']) || 
            empty($_POST['nim']) || 
            empty($_POST['kode_jenis_ibadah']) || 
            !isset($_FILES['foto'])
        ) {
            echo json_encode(["status" => false, "message" => "Lengkapi semua data, termasuk jenis ibadah & foto."]);
            exit;
        }

        $nama       = htmlspecialchars($_POST['nama']);
        $nim        = htmlspecialchars($_POST['nim']);
        $kodeIbadah = $_POST['kode_jenis_ibadah'];

        // -------------------------------
        // VALIDASI FOTO
        // -------------------------------
        $foto     = $_FILES['foto'];
        $namaFile = $foto['name'];
        $tmpName  = $foto['tmp_name'];
        $error    = $foto['error'];

        if ($error !== UPLOAD_ERR_OK) {
            echo json_encode(["status" => false, "message" => "Upload foto gagal."]);
            exit;
        }

        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed_ext)) {
            echo json_encode(["status" => false, "message" => "Format foto tidak didukung."]);
            exit;
        }

        $newFileName = 'foto_' . uniqid() . '.' . $ext;
        $uploadDir   = __DIR__ . '/../../../public/uploads';
        $targetPath  = $uploadDir . '/' . $newFileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (!is_writable($uploadDir)) {
            echo json_encode(["status" => false, "message" => "Folder upload tidak memiliki izin tulis."]);
            exit;
        }

        if (!move_uploaded_file($tmpName, $targetPath)) {
            echo json_encode(["status" => false, "message" => "Gagal mengupload foto ke server."]);
            exit;
        }

        // -------------------------------
        // INSERT TABEL presensi (UTAMA)
        // -------------------------------
        $id_presensi = uniqid("presensi_");
        $now         = date('Y-m-d H:i:s');

        // Perhatikan: key di array HARUS cocok dengan nama kolom tabel
        $dataPresensi = [
            'id_presensi'     => $id_presensi,
            'nama'            => $nama,
            'nim'             => $nim,
            'foto'            => $newFileName,
            'id_prodi'        => null,          // sesuaikan kalau nanti diisi
            'status'          => 1,
            'is_approved'     => 0,
            'created_by'      => 'user',
            'created_on'      => $now,
            'updated_by'      => null,
            'updated_on'      => null,
            'import_batch'    => null,
            'import_filename' => null
        ];

        // PAKAI insertPresensi, BUKAN tambahPresensi (karena tambahPresensi pakai SQL custom)
        $insertPresensi = $presensi_model->insertPresensi($dataPresensi);

        if (!$insertPresensi) {
            echo json_encode(["status" => false, "message" => "Gagal menyimpan data presensi."]);
            exit;
        }

        // -------------------------------
        // INSERT TABEL presensi_detail
        // -------------------------------
        $detailData = [
            'id_presensi_detail' => uniqid("detail_"),
            'id_presensi'        => $id_presensi,
            'kode_jenis_ibadah'  => $kodeIbadah,
            'status'             => 1,
            'created_on'         => $now,
            'created_by'         => 'user',
            'updated_on'         => null,
            'import_batch'       => null,
            'import_filename'    => null
        ];

        $insertDetail = $presensi_model->insertPresensiDetail($detailData);

        if (!$insertDetail) {
            echo json_encode(["status" => false, "message" => "Gagal menyimpan detail presensi."]);
            exit;
        }

        echo json_encode([
            "status"  => true,
            "message" => "Presensi berhasil disimpan."
        ]);
        exit;
    }


}