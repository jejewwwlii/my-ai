<?php

class presensi extends Controller {

    public function index() {
        $presensi_model = new presensi_model();
        $data['jenis_ibadah'] = $presensi_model->getAllJenisIbadah();

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/presensi', $data);
        $this->view('_user_framework/footer');

    }

    public function storeNewData() {
        $presensi_model = new presensi_model();

        if (
            empty($_POST['nama']) || 
            empty($_POST['nim']) || 
            empty($_POST['kode_jenis_ibadah']) || 
            !isset($_FILES['foto'])
        ) {
            echo json_encode(["status" => false, "message" => "Lengkapi semua data, termasuk jenis ibadah"]);
            exit;
        }

        $foto = $_FILES['foto'];
        $namaFile = $foto['name'];
        $tmpName = $foto['tmp_name'];
        $error = $foto['error'];

        if ($error === UPLOAD_ERR_OK) {
            $ext = pathinfo($namaFile, PATHINFO_EXTENSION);
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array(strtolower($ext), $allowed_ext)) {
                echo json_encode(["status" => false, "message" => "Format foto tidak didukung"]);
                exit;
            }

            $newFileName = 'foto_' . uniqid() . '.' . $ext;
            $uploadDir = __DIR__ . '/../../../public/uploads';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!is_writable($uploadDir)) {
                echo json_encode(["status" => false, "message" => "Folder upload tidak bisa ditulis"]);
                exit;
            }

            $targetPath = $uploadDir . '/' . $newFileName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                $id_presensi = uniqid("presensi_");

                $insertDetail = $presensi_model->insertPresensiDetail([
                    'id_presensi_detail' => uniqid("detail_"),
                    'id_presensi'         => $id_presensi,
                    'kode_jenis_ibadah'   => $_POST['kode_jenis_ibadah'],
                    'status'              => 1,
                    'created_by'          => 'user', 
                ]);

                //ditambah is_approved

                if (!$insertDetail) {
                    echo json_encode(["status" => false, "message" => "Gagal simpan detail presensi"]);
                    exit;
                }

                $data = [
                    'id_presensi' => $id_presensi,
                    'nama'        => htmlspecialchars($_POST['nama']),
                    'nim'         => htmlspecialchars($_POST['nim']),
                    'foto'        => $newFileName,
                    'is_approved' => 0, 
                ];

                $insert = $presensi_model->tambahPresensi($data);
                if ($insert) {
                    echo json_encode([
                        "status" => true,
                        "message" => "Presensi berhasil disimpan"
                    ]);
                } else {
                    echo json_encode([
                        "status" => false,
                        "message" => "Gagal menyimpan ke database"
                    ]);
                }
            } else {
                echo json_encode(["status" => false, "message" => "Gagal upload foto"]);
            }
        } else {
            echo json_encode(["status" => false, "message" => "Upload foto gagal"]);
        }

        exit;
    }

}
