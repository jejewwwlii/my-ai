<?php
class ibadah_model {

    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getUserData($nama, $debug = 0) {
        $sql = "SELECT nama, nim FROM presensi";
        $cond = ['nama' => $nama];
        $result = $this->db->runSelectQuery($sql, $cond, null, false, $debug);
        return $result[0] ?? null;
    }


    public function getKehadiran($nama, $debug = 0) {
        $sql = "SELECT pd.kode_jenis_ibadah 
                FROM presensi_detail pd 
                JOIN presensi p ON pd.id_presensi = p.id_presensi";

        $cond = [
            'p.nama' => $nama,
            'p.is_approved' => 1
        ];

        $results = $this->db->runSelectQuery($sql, $cond, null, false,  $debug);

        $kehadiran = [
            'wajib' => 0,
            'pm' => 0,
            'sivitas' => 0,
        ];

        if (is_array($results)) {
            foreach ($results as $row) {
                switch (strtoupper($row['kode_jenis_ibadah'])) {
                    case 'WJ':
                        $kehadiran['wajib']++;
                        break;
                    case 'PM':
                        $kehadiran['pm']++;
                        break;
                    case 'SV':
                        $kehadiran['sivitas']++;
                        break;
                }
            }
        }

        return $kehadiran;
    }

    public function cekSurat($nim, $debug = 0) {
        $sql = "SELECT file_surat FROM surat ";
        $cond = [
            'nim' => $nim,
            'status' => 1
        ];
        $result = $this->db->runSelectQuery($sql, $cond, null, false,   $debug);
        return $result[0]['file_surat'] ?? null;
    }

    public function cekSuratDiterbitkan($nim, $debug = 0) {
        $sql = "SELECT id_surat FROM surat";
        $cond = [
            'nim' => $nim,
            'status' => 1 
        ];
        $result = $this->db->runSelectQuery($sql, $cond, null, false, $debug);
        return !empty($result);
    }

}

