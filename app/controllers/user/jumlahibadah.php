<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


class jumlahibadah extends Controller {

    public function __construct() {
        $this->db = new MyQuery();
    }

    public function index() {
        // $username = $_SESSION['UkridaID'];
        $ibadah_model = new ibadah_model();
        $nama = $_SESSION['full_name'];
         $nim = $_SESSION['UkridaID'];

        $dataUser = ['nama' => $nama, 'nim' => $nim]; 

        // $dataUser = $ibadah_model->getUserData($nama);
        $kehadiran = $ibadah_model->getKehadiran($nama);
        // $file_surat = $ibadah_model->cekSurat($dataUser['nim']);

        $surat_diterbitkan = $ibadah_model->cekSuratDiterbitkan($nim);


        $data = [
            'nama' => $dataUser['nama'],
            'nim' => $dataUser['nim'],
            'kehadiran' => $kehadiran,
            // 'file_surat' => $file_surat,
            'surat_diterbitkan' => $surat_diterbitkan
        ];

        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/jumlahibadah', $data);
        $this->view('_user_framework/footer');

    }

    public function unduh_surat() {
        if (isset($_SESSION['full_name']) && isset($_SESSION['UkridaID'])) {
            $nama = $_SESSION['full_name'];
            $nim = $_SESSION['UkridaID'];
            
            $surat_model = new surat_model();
            // Panggil generator PDF dengan mode 'D' (Download)
            $surat_model->generateSuratIbadah($nim, $nama, 'D');
        } else {
            header("Location: ".BASE_URL); 
            exit();
        }
    }

}

?>