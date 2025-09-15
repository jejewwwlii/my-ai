<?php
class presensi_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
        // $this->db2 = new MyQuery('references');
    }

    public function getAllJenisIbadah($cond = null, $extra = null, $checkSize = true, $debug = 0) {
        $sql="SELECT * FROM master_jenis_ibadah";
        $cond['status'] = 1;
        $result = $this->db->runSelectQuery($sql, $cond, $extra, $checkSize , $debug);
        return $result;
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
        $result = $this->db->runUpdateQuery($sql, $data, $cond, null, $debug);
        return $result;
    }

    public function insertPresensiDetail($data) {
        $sql = "INSERT INTO presensi_detail";
        $result = $this->db->runInsertQuery($sql, $data);
        return $result;
    }

    public function insertPresensi($data, $debug = 0) {
        $sql = "INSERT INTO presensi";
        return $this->db->runInsertQuery($sql, $data, $debug);
    }

    public function getPresensiFiltered($cond = null, $extra = null, $checkSize = true, $debug = 0) {
        $sql = "SELECT p.id_presensi, p.nim, p.nama, p.foto, p.status, mji.nama_jenis_ibadah,
                DATE_FORMAT(p.created_on, '%d %M %Y') as tanggal_presensi 
                FROM presensi p 
                JOIN presensi_detail pd ON p.id_presensi = pd.id_presensi 
                JOIN master_jenis_ibadah mji ON pd.kode_jenis_ibadah = mji.kode_jenis_ibadah";
        return $this->db->runSelectQuery($sql, $cond, $extra, $checkSize, $debug);
    }

}
?>
