<?php

class select_model {
    private $db;

    public function __construct(){
        $this->db = new Database('default');
    }

    public function selectJenisIdentitas($search = "") {
        $this->db1->query('SELECT kd_jenis_identitas id, jenis_identitas as text FROM master_jenis_identitas WHERE status = :status AND jenis_identitas like :search');
        $this->db1->bind('status', 1);
        $this->db1->bind('search', '%'.$search.'%');
        return $this->db1->resultAll();
    }

    public function selectKota($search = "") {
        $this->db->query('SELECT kd_kota id, kota as text FROM master_kota WHERE status = :status AND kota like :search');
        $this->db->bind('status', 1);
        $this->db->bind('search', '%'.$search.'%');
        return $this->db->resultAll();
    }

}

?>