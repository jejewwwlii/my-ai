<?php

class jadwal_model {
    private $db;
    
    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getAllJadwal($cond = null, $extra = null, $checkSize = true, $debug = 0){
        $sql="SELECT * FROM jadwal";
        $cond['status'] = 1;
        $result = $this->db->runSelectQuery($sql, $cond, $extra, $checkSize , $debug);
        return $result;
    }

    public function tambahJadwal($data, $debug = 0){
        $sql = "INSERT INTO jadwal";
        $result = $this->db->runInsertQuery($sql, $data, $debug);
        return $result;
    }

    public function updateJadwal($data, $id_jadwal, $debug = 0){
        $sql = "UPDATE jadwal"; 
        $cond = [
            'id_jadwal' => $id_jadwal
        ];
        $result = $this->db->runUpdateQuery($sql, $data, $cond, null, $debug);
        return $result;
    }

    public function deleteJadwal($data, $id_jadwal, $debug = 0){
        $sql = "UPDATE jadwal"; 
        $cond = [
            'id_jadwal' => $id_jadwal
        ];
        $result = $this->db->runDeleteQuery($sql, $cond, null, $debug);
        return $result;
    }


    // public function getSingleJenisIdentitas($kd_jenis_identitas) {
    //     $this->db->query('SELECT * FROM master_jenis_identitas WHERE kd_jenis_identitas = :kd_jenis_identitas');
    //     $this->db->bind('kd_jenis_identitas', $kd_jenis_identitas);
    //     return $this->db->result();
    // }

    // public function getAllKota() {
    //     $this->db->query('SELECT * FROM master_kota WHERE status = :status ORDER BY kota ASC');
    //     $this->db->bind('status', 1);
    //     return $this->db->resultAll();
    // }

    // public function getSingleKota($kd_kota) {
    //     $this->db->query('SELECT * FROM master_kota WHERE kd_kota = :kd_kota');
    //     $this->db->bind('kd_kota', $kd_kota);
    //     return $this->db->result();
    // }

}

?>