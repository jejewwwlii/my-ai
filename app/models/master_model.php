<?php

class master_model {
    private $db;
    
    public function __construct(){
        $this->db = new Database;
    }

    public function getAllJenisIdentitas(){
        $this->db->query("SELECT * FROM master_jenis_identitas WHERE status = :status ORDER BY jenis_identitas ASC");
        $this->db->bind('status', 1);
        return $this->db->resultAll();
    }

    public function getSingleJenisIdentitas($kd_jenis_identitas) {
        $this->db->query('SELECT * FROM master_jenis_identitas WHERE kd_jenis_identitas = :kd_jenis_identitas');
        $this->db->bind('kd_jenis_identitas', $kd_jenis_identitas);
        return $this->db->result();
    }

    public function getAllKota() {
        $this->db->query('SELECT * FROM master_kota WHERE status = :status ORDER BY kota ASC');
        $this->db->bind('status', 1);
        return $this->db->resultAll();
    }

    public function getSingleKota($kd_kota) {
        $this->db->query('SELECT * FROM master_kota WHERE kd_kota = :kd_kota');
        $this->db->bind('kd_kota', $kd_kota);
        return $this->db->result();
    }

}

?>