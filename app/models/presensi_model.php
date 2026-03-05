<?php
class presensi_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
        $this->db2 = new MyQuery('references');
    }

    public function getDb() {
        return $this->db;
    }

    public function getDbMahasiswa() {
        return $this->db2; // akses DB mahasiswa
    }

    public function getAllJenisIbadah($cond = null, $extra = null, $checkSize = true, $debug = 0) {
        $sql = "SELECT * FROM master_jenis_ibadah 
                WHERE status = 1 
                AND nama_jenis_ibadah IN ('Ibadah PM', 'Ibadah Sivitas', 'Ibadah Wajib')";
        return $this->db->runSelectQuery($sql, null, $extra, $checkSize, $debug);
    }

    public function tambahPresensi($data, $debug = 0){
        $sql = "INSERT INTO presensi";
        return $this->db->runInsertQuery($sql, $data, $debug);
    }

    public function updatePresensi($data, $id_presensi, $debug = 0){
        $sql = "UPDATE presensi";

        $cond = [
            'id_presensi' => $id_presensi
        ];

        return $this->db->runUpdateQuery($sql, $data, $cond, null, $debug);
    }

    public function insertPresensi($data, $debug = 0) {
        $sql = "INSERT INTO presensi";
        return $this->db->runInsertQuery($sql, $data, $debug); 
    }

    public function insertPresensiDetail($data) {
        $sql = "INSERT INTO presensi_detail";
        return $this->db->runInsertQuery($sql, $data, false);
    }

    public function getPresensiFiltered($cond = null, $extra = null, $checkSize = true, $debug = 0) {
        $sql = "SELECT p.id_presensi, p.nim, p.nama, p.foto, p.status, mji.nama_jenis_ibadah,
                DATE_FORMAT(p.created_on, '%d %M %Y') as tanggal_presensi 
                FROM presensi p 
                JOIN presensi_detail pd ON p.id_presensi = pd.id_presensi 
                JOIN master_jenis_ibadah mji ON pd.kode_jenis_ibadah = mji.kode_jenis_ibadah";
        return $this->db->runSelectQuery($sql, $cond, $extra, $checkSize, $debug);
    }

    public function getLastPresensiByNim($nim) {
        $sql = "SELECT 
                    mji.nama_jenis_ibadah,
                    DATE_FORMAT(p.created_on, '%d %M %Y') AS tanggal_presensi,
                    p.is_approved
                FROM presensi p
                JOIN presensi_detail pd ON p.id_presensi = pd.id_presensi
                JOIN master_jenis_ibadah mji ON pd.kode_jenis_ibadah = mji.kode_jenis_ibadah"; 

        $cond = ['p.nim' => $nim]; 
        $extra = [
            'order' => 'p.created_on DESC',
            'limit' => 1
        ];

        return $this->db->runSelectQuery($sql, $cond, $extra, false);
    }

    public function generateKodeBaru() {
        $kode = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8));
        $expired_at = date('Y-m-d H:i:s', strtotime('+30 seconds'));
        $created_on = date('Y-m-d H:i:s');

        $sql = "INSERT INTO kode_verifikasi";
        $this->db->runInsertQuery($sql, [
            'kode' => $kode, 
            'expired_at' => $expired_at,
            'created_on' => $created_on
        ]);

        return $kode;
    }

    public function getKodeValid() {
        $sql = "SELECT kode FROM kode_verifikasi WHERE expired_at > NOW() ORDER BY  created_on DESC LIMIT 1";
        $result = $this->db->runSelectQuery($sql, null, null, false);
        
        if ($result && isset($result[0]['kode'])) {
            return $result[0]['kode'];
        }

        return $this->generateKodeBaru();
    }

    public function getDuaKodeTerakhir() {
        $sql = "SELECT kode FROM kode_verifikasi";

        $extra = [
            'order' => 'created_on DESC', 
            'limit' => 2
        ];

        $hasilQuery = $this->db->runSelectQuery($sql, null, $extra, false);
        $daftarKode = [];
        if (!empty($hasilQuery)) {
            foreach ($hasilQuery as $row) {
                $daftarKode[] = $row['kode'];
            }
        }

        return $daftarKode;
    }

    public function getEventAktif() {
        $sql = "SELECT 
                    j.id AS id_jadwal,  
                    j.title,
                    j.description,
                    j.poster, 
                    DATE_FORMAT(j.date, '%d %M %Y') AS date,
                    mji.nama_jenis_ibadah AS jenis_ibadah,
                    j.kode_jenis_ibadah,
                    j.status
                FROM jadwal j
                LEFT JOIN master_jenis_ibadah mji ON j.kode_jenis_ibadah = mji.kode_jenis_ibadah
                WHERE j.status = 1 
                AND DATE(j.date) = CURDATE()
                ORDER BY j.date ASC 
                LIMIT 1";

        $result = $this->db->runSelectQuery($sql, null, null, false);
        return $result ? $result[0] : null;
    }

    public function getPresensiFilteredCustom($where, $extra = null, $debug = 0) {
        $sql = "SELECT p.id_presensi, p.nim, p.nama, p.foto, p.status, p.is_import,
                    mji.nama_jenis_ibadah, DATE_FORMAT(p.created_on, '%d %M %Y') AS tanggal_presensi
                FROM presensi p
                JOIN presensi_detail pd ON p.id_presensi = pd.id_presensi
                JOIN master_jenis_ibadah mji ON pd.kode_jenis_ibadah = mji.kode_jenis_ibadah
                WHERE $where";

        return $this->db->runSelectQuery($sql, null, $extra, false, $debug);
    }

    public function deletePresensiWithDetail($id_presensi, $debug = 0) {
        try {
            // 1) hapus detail dulu (kalau 0 baris, TETAP bukan error)
            $this->db->runDeleteQuery(
                "DELETE FROM presensi_detail",
                ['id_presensi' => $id_presensi],
                null,
                $debug
            );

            // 2) hapus presensi utama
            $this->db->runDeleteQuery(
                "DELETE FROM presensi",
                ['id_presensi' => $id_presensi],
                null,
                $debug
            );

            // 3) verifikasi: kalau sudah tidak ada di DB => sukses
            $cek = $this->db->runSelectQuery(
                "SELECT id_presensi FROM presensi",
                ['id_presensi' => $id_presensi],
                ['limit' => 1],
                false
            );

            return empty($cek);

        } catch (Throwable $e) {
            error_log("Delete presensi error: " . $e->getMessage());
            return false;
        }
    }




}
?>
