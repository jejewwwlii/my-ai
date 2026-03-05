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


    public function getKehadiran($nim, $jenis_ibadah = null, $debug = 0) {
        $sql = "SELECT pd.kode_jenis_ibadah 
                FROM presensi_detail pd 
                JOIN presensi p ON pd.id_presensi = p.id_presensi";

        $cond = [
            'p.nim' => $nim,
            'p.is_approved' => 1
        ];

        if ($jenis_ibadah !== null) {
            switch (strtolower($jenis_ibadah)) {
                case 'ibadah wajib':
                    $cond['pd.kode_jenis_ibadah'] = 'WJ';
                    break;
                case 'ibadah pm':
                    $cond['pd.kode_jenis_ibadah'] = 'PM';
                    break;
                case 'ibadah sivitas':
                    $cond['pd.kode_jenis_ibadah'] = 'SV';
                    break;
            }
        }


        $results = $this->db->runSelectQuery($sql, $cond, null, false,  $debug);
        return is_array($results) ? count($results) : 0;

        // $kehadiran = [
        //     'wajib' => 0,
        //     'pm' => 0,
        //     'sivitas' => 0,
        // ];

        // if (is_array($results)) {
        //     foreach ($results as $row) {
        //         switch (strtoupper($row['kode_jenis_ibadah'])) {
        //             case 'WJ':
        //                 $kehadiran['wajib']++;
        //                 break;
        //             case 'PM':
        //                 $kehadiran['pm']++;
        //                 break;
        //             case 'SV':
        //                 $kehadiran['sivitas']++;
        //                 break;
        //         }
        //     }
        // }

        // return $kehadiran;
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

    public function getJumlahKehadiran($nim, $jenis_ibadah) {
        $query = "SELECT COUNT(*) as jumlah FROM presensi 
                WHERE nim = :nim AND jenis_ibadah = :jenis";
        $this->db->query($query);
        $this->db->bind(':nim', $nim);
        $this->db->bind(':jenis', $jenis_ibadah);
        $result = $this->db->single();
        return $result ? $result['jumlah'] : 0;
    }

    public function getTotalIbadahByNim($nim) {
        $sql = "SELECT 
                    SUM(CASE WHEN pd.kode_jenis_ibadah = 'WJ' THEN 1 ELSE 0 END) AS wajib,
                    SUM(CASE WHEN pd.kode_jenis_ibadah = 'PM' THEN 1 ELSE 0 END) AS pm,
                    SUM(CASE WHEN pd.kode_jenis_ibadah = 'SV' THEN 1 ELSE 0 END) AS sivitas
                FROM presensi_detail pd
                JOIN presensi p ON pd.id_presensi = p.id_presensi";

        $cond = [
            'p.nim' => $nim,
            'p.is_approved' => 1
        ];

        $result = $this->db->runSelectQuery($sql, $cond, null, false);

        if (empty($result)) return 0;

        $data = $result[0];
        return (int)$data['wajib'] + (int)$data['pm'] + (int)$data['sivitas'];
    }


}

