<?php

class jumlahibadah extends Controller {

    public function __construct() {
        $this->db = new MyQuery();
    }

    public function index() {

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['UkridaID']) || !isset($_SESSION['full_name'])) {
            header("Location: " . BASE_URL);
            exit();
        }

        $nama = $_SESSION['full_name'];
        $nim = $_SESSION['UkridaID'];
        $ibadah_model = new ibadah_model();

        $presensiPending = isset($_GET['presensi']) && $_GET['presensi'] === 'pending';
        
        $wj = $ibadah_model->getKehadiran($nim, 'ibadah wajib');
        $pm = $ibadah_model->getKehadiran($nim, 'ibadah pm');
        $sv = $ibadah_model->getKehadiran($nim, 'ibadah sivitas');

        $total_ibadah = $wj + $pm + $sv;
        $_SESSION['jumlah_ibadah'] = $total_ibadah; 

        $target_wajib = 3;
        $target_pm = 10;
        $target_sv = 10;
        $target_kelulusan = 20;

        $syarat_kelulusan_terpenuhi = ($total_ibadah >= $target_kelulusan);
        $surat_diterbitkan = $ibadah_model->cekSuratDiterbitkan($nim);

        $status_wajib   = $this->getStatus($wj, $target_wajib);
        $status_pm      = $this->getStatus($pm, $target_pm);
        $status_sv = $this->getStatus($sv, $target_sv);

        $data = [
            'nama' => $nama,
            'nim' => $nim,
            'wajib' => $wj,
            'pm' => $pm,
            'sivitas' => $sv,
            'total_ibadah' => $total_ibadah,
            'status_wajib' => $status_wajib,
            'status_pm' => $status_pm,
            'status_sivitas' => $status_sv,
            'target_wajib' => $target_wajib,
            'target_pm' => $target_pm,
            'target_sivitas' => $target_sv,
            'target_kelulusan' => $target_kelulusan,
            'syarat_kelulusan_terpenuhi' => $syarat_kelulusan_terpenuhi,
            'surat_diterbitkan' => $surat_diterbitkan,
            'presensi_pending' => $presensiPending,
        ];

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop', $data);
        $this->view('user/jumlahibadah', $data);
        $this->view('_user_framework/footer');

    }

    public function unduh_surat() {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        if (session_status() == PHP_SESSION_NONE) session_start();

        ob_start();

        require_once __DIR__ . '/../../../vendor/setasign/fpdf/fpdf.php';
        require_once __DIR__ . '/../../../app/models/surat_model.php';

        
        if (isset($_SESSION['full_name']) && isset($_SESSION['UkridaID'])) {
            $nama = $_SESSION['full_name'];
            $nim = $_SESSION['UkridaID'];
            
            $surat_model = new surat_model();
            $surat_model->generateSuratIbadah($nim, $nama, 'D');
        } else {
            header("Location: ".BASE_URL); 
            exit();
        }
        ob_end_flush();
        exit;
    }

    private function getStatus($jumlah, $target)
    {
        $persen = ($target > 0) ? ($jumlah / $target) * 100 : 0;
        if ($persen >= 100) {
            return 'Tercapai';
        } elseif ($persen >= 70) {
            return 'Hampir Tercapai';
        } else {
            return 'Belum Tercapai';
        }
    }

}

?>